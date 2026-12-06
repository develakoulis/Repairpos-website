"""Isolated end-to-end checks. Uses dummy contacts, no real SMTP or Google calls."""
import csv
import http.cookiejar
import io
import json
import os
from pathlib import Path
import re
import shutil
import socket
import sqlite3
import subprocess
import sys
import tempfile
import time
import urllib.error
import urllib.parse
import urllib.request

root = Path(__file__).resolve().parents[1]
php = sys.argv[1] if len(sys.argv) > 1 else 'php'
checks = 0

def check(value, message):
    global checks
    assert value, message
    checks += 1

def fields(html):
    return dict(re.findall(r'name="(csrf|submission_key)" value="([a-f0-9]+)"', html))

with tempfile.TemporaryDirectory(prefix='repairpos-http-') as tmp:
    automatic_db = '--default-db' in sys.argv[2:]
    if automatic_db:
        # Mirror cPanel's layout and exercise a deployment with no DB environment value.
        deployed_root = Path(tmp) / 'public_html'
        deployed_root.mkdir()
        for directory in ['includes', 'migrations', 'partials', 'scripts', 'tests']:
            shutil.copytree(root / directory, deployed_root / directory)
        for page in root.glob('*.php'):
            shutil.copy2(page, deployed_root / page.name)
        root = deployed_root
    db_path = str(Path(tmp) / ('repairpos-private/leads.sqlite' if automatic_db else 'leads.sqlite'))
    password_hash = subprocess.check_output([php, '-r', 'echo password_hash("local-test-password", PASSWORD_DEFAULT);'], text=True)
    env = os.environ.copy()
    env.update(REPAIRPOS_ENV='development', REPAIRPOS_DB_PATH=db_path, REPAIRPOS_MAIL_TRANSPORT='smtp',
               REPAIRPOS_ADMIN_PASSWORD_HASH=password_hash, REPAIRPOS_SMTP_PASSWORD='',
               REPAIRPOS_GTM_ID='', REPAIRPOS_ADS_ID='', REPAIRPOS_ADS_LABEL='', REPAIRPOS_GA4_ID='', REPAIRPOS_MAILER_PATH=str(Path(tmp) / 'missing'))
    if automatic_db:
        env.pop('REPAIRPOS_DB_PATH', None)
        public_default = subprocess.run([
            php, '-d', 'pcre.jit=0', '-r',
            '$_SERVER["DOCUMENT_ROOT"] = $argv[1]; require "includes/marketing.php"; rp_db();', tmp
        ], cwd=root, env=env, capture_output=True)
        check(public_default.returncode != 0 and not Path(db_path).exists(),
              'Automatic storage fails closed when a broader document root would expose it')
    with socket.socket() as sock:
        sock.bind(('127.0.0.1', 0))
        port = sock.getsockname()[1]
    base = f'http://127.0.0.1:{port}'
    with open(Path(tmp) / 'server.log', 'w+') as log:
        server = subprocess.Popen([php, '-d', 'pcre.jit=0', '-S', f'127.0.0.1:{port}', 'tests/router.php'], cwd=root, env=env, stdout=log, stderr=log)
        try:
            jar = http.cookiejar.CookieJar()
            client = urllib.request.build_opener(urllib.request.HTTPCookieProcessor(jar))
            def request(path, data=None, opener=client):
                try:
                    response = opener.open(base + path, urllib.parse.urlencode(data).encode() if data is not None else None, timeout=5)
                except urllib.error.HTTPError as error:
                    response = error
                return response.status, response.read().decode(), response.headers
            for _ in range(40):
                try:
                    status, html, headers = request('/contact')
                    break
                except urllib.error.URLError:
                    time.sleep(.05)
            else:
                raise AssertionError('Server failed to start')
            check(status == 200 and fields(html), 'Form issues CSRF and submission key')
            check('no-store' in headers['Cache-Control'], 'Receipt pages cannot be cached')
            check('gtag/js' not in html and 'marketing.js' in html, 'Legacy GA4 tag removed')
            check('id="rp-consent"' not in html and 'Your cookie choices' not in html and 'data-cookie-settings' not in html, 'Public pages have no cookie banner or dead settings button')
            privacy = request('/privacy')[1]
            check('id="cookie-settings"' in privacy and 'id="rp-save"' in privacy and 'Analytics runs by default' in privacy, 'Privacy page provides inline preferences and explains analytics defaults')
            check('rp-lead-receipt' not in request('/contact?success=1')[1], 'Fake success is not a receipt')
            payload = dict(fields(html), name='Test User', business='=TEST()', email='test@example.com', phone='', industry='Computer repair', message='Test enquiry', intent='demo', attribution='{}', website='')
            status, bad, _ = request('/send-contact.php', dict(payload, email='bad'))
            check('valid email' in bad and 'rp-lead-receipt' not in bad, 'Invalid input has no receipt')
            conn = sqlite3.connect(db_path)
            check(conn.execute('select count(*) from leads').fetchone()[0] == 0, 'Invalid input creates no lead')
            status, bad, _ = request('/send-contact.php', dict(payload, csrf='bad'))
            check('form expired' in bad and conn.execute('select count(*) from leads').fetchone()[0] == 0, 'CSRF failure creates no lead')
            status, bad, _ = request('/send-contact.php', dict(payload, website='spam'))
            check('rp-lead-receipt' not in bad and conn.execute('select count(*) from leads').fetchone()[0] == 0, 'Honeypot creates no lead')
            status, saved, _ = request('/send-contact.php', payload)
            check(status == 200 and 'rp-lead-receipt' in saved and 'received your enquiry' in saved, 'Successful commit generates receipt')
            check('Enquiry sent successfully' in saved and 'id="contactForm"' not in saved, 'Success replaces the form with a prominent confirmation')
            check('Confirmation email sent to' not in saved, 'Failed acknowledgement does not claim email was sent')
            check(conn.execute('select count(*) from leads').fetchone()[0] == 1, 'Exactly one saved lead')
            check(Path(db_path).stat().st_mode & 0o777 == 0o600, 'Database file is private')
            if automatic_db:
                check(Path(db_path).parent.stat().st_mode & 0o777 == 0o700, 'Automatic database directory is private')
            check(conn.execute('select notification_status from leads').fetchone()[0] == 'failed', 'SMTP failure preserves lead')
            check(conn.execute('select status from lead_acknowledgements').fetchone()[0] == 'failed', 'Failed acknowledgement preserves saved enquiry')
            check(conn.execute('select attribution from leads').fetchone()[0] == '[]', 'No consent means no saved marketing attribution')
            check('rp-lead-receipt' not in request('/contact')[1], 'Reload consumes receipt')
            check('rp-lead-receipt' not in request('/send-contact.php', payload)[1], 'Same form retry has no receipt')
            check(conn.execute('select count(*) from milestones').fetchone()[0] == 1, 'Retry does not duplicate milestones')
            check(conn.execute('select count(*) from lead_acknowledgements').fetchone()[0] == 1, 'Form retry does not create another acknowledgement')
            anonymous = urllib.request.build_opener()
            status, blocked, anonymous_headers = request('/admin-leads?export=leads', opener=anonymous)
            check('text/csv' not in anonymous_headers.get('Content-Type', '') and 'test@example.com' not in blocked, 'Anonymous exports blocked')
            status, login, _ = request('/admin-leads')
            check('marketing.js' not in login, 'Admin has no tracking')
            status, admin, _ = request('/admin-leads', dict(fields(login), action='login', username='admin', password='local-test-password'))
            check('Export leads' in admin, 'Correct password signs in')
            status, exported, headers = request('/admin-leads?export=leads')
            rows = list(csv.reader(io.StringIO(exported)))
            check(status == 200 and rows[1][4] == "'=TEST()", 'Authenticated export prevents spreadsheet formula injection')
            lead_id = conn.execute('select id from leads').fetchone()[0]
            csrf = fields(admin)['csrf']
            request('/admin-leads', dict(csrf='bad', action='update', id=lead_id, stage='Qualified', confirmed='1'))
            check(conn.execute('select stage from leads').fetchone()[0] == 'New', 'Stage CSRF protected')
            request('/admin-leads', dict(csrf=csrf, action='update', id=lead_id, stage='Qualified', confirmed='1'))
            check(conn.execute('select stage from leads').fetchone()[0] == 'Qualified', 'Manual qualification persists')
            request('/admin-leads', dict(csrf=csrf, action='update', id=lead_id, stage='Contacted'))
            request('/admin-leads', dict(csrf=csrf, action='update', id=lead_id, stage='Qualified'))
            check(conn.execute("select count(*) from milestones where event='qualify_lead'").fetchone()[0] == 1, 'Repeated stage is deduplicated')
            for private in ['/includes/marketing.php', '/migrations/001_leads.sql', '/.git/config', '/tests/router.php', '/x.sqlite']:
                check(request(private)[0] == 403, 'Private routes blocked: ' + private)
            request('/admin-leads', dict(csrf=csrf, action='clear-marketing', id=lead_id))
            check('"ads":false' in conn.execute('select consent from leads').fetchone()[0], 'Staff can withdraw stored marketing consent')
            # A second browser grants permission; its actual URL-encoded cookie is decoded by PHP.
            jar2 = http.cookiejar.CookieJar()
            client2 = urllib.request.build_opener(urllib.request.HTTPCookieProcessor(jar2))
            choice = urllib.parse.quote(json.dumps(dict(v=1, at=int(time.time()), analytics=True, ads=True)))
            jar2.set_cookie(http.cookiejar.Cookie(0, 'rp_consent', choice, None, False, '127.0.0.1', False, False, '/', True, False, None, True, None, None, {}))
            _, form2, _ = request('/contact', opener=client2)
            touch = dict(at=int(time.time())-60, landing_page='/computer-repair-shop-software?email=private', utm_source='google', utm_campaign='computers', referrer='https://google.com/search?q=private')
            clicks = dict(at=int(time.time())-60, landing_page='/', gclid='testClick')
            attr = json.dumps(dict(analytics=dict(first=touch, latest=touch), ads=dict(first=clicks, latest=clicks)))
            payload2 = dict(payload, **fields(form2), attribution=attr, business='Consented Repair Shop')
            request('/send-contact.php', payload2, opener=client2)
            stored = json.loads(conn.execute("select attribution from leads where business='Consented Repair Shop'").fetchone()[0])
            check(stored['analytics']['first']['utm_campaign'] == 'computers' and stored['ads']['latest']['gclid'] == 'testClick', 'Consented campaign and click IDs persist through real POST')
            check(stored['analytics']['first']['landing_page'] == '/computer-repair-shop-software', 'HTTP attribution removes personal URL parameters')
            check(stored['analytics']['first']['referrer'] == 'google.com', 'HTTP attribution removes referrer queries')
            status, imported, _ = request('/admin-leads?export=offline')
            check('RepairPOS Enquiry' in imported and 'testClick' in imported and 'test@example.com' not in imported, 'Ads export contains consented identifiers without contact details')
            check('private' not in imported, 'Ads export excludes private query content')
            # Login throttle is persistent across new anonymous sessions.
            _, login_form, _ = request('/admin-leads', opener=client2)
            login_data = dict(fields(login_form), action='login', username='admin', password='incorrect')
            for _ in range(5): request('/admin-leads', login_data, opener=client2)
            _, throttled, _ = request('/admin-leads', login_data, opener=client2)
            check('Too many attempts' in throttled, 'Repeated incorrect passwords are throttled')
            # A database under the public root must be rejected before it is created.
            public_env = env.copy()
            public_env['REPAIRPOS_DB_PATH'] = str(root / 'tests' / 'must-not-exist.sqlite')
            public = subprocess.run([php, '-d', 'pcre.jit=0', 'scripts/leads.php', 'init'], cwd=root, env=public_env, capture_output=True)
            check(public.returncode != 0 and not (root / 'tests' / 'must-not-exist.sqlite').exists(), 'Public database paths fail closed')
            # Retention removes stale records, with FK cascades.
            conn.execute("update leads set updated_at='2000-01-01T00:00:00Z'")
            conn.commit()
            subprocess.check_call([php, '-d', 'pcre.jit=0', 'scripts/leads.php', 'purge'], cwd=root, env=env, stdout=subprocess.DEVNULL)
            check(conn.execute('select count(*) from leads').fetchone()[0] == 0, 'Retention purges inactive personal data')
            check(conn.execute('select count(*) from milestones').fetchone()[0] == 0, 'Retention cascades milestones')
            check(conn.execute('select count(*) from lead_acknowledgements').fetchone()[0] == 0, 'Retention cascades acknowledgement state')
            conn.close()
            print(f'Passed {checks} HTTP checks.')
        finally:
            server.terminate()
            server.wait(timeout=5)
