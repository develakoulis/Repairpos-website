CREATE TABLE IF NOT EXISTS leads (
    id TEXT PRIMARY KEY,
    submission_key TEXT NOT NULL UNIQUE,
    name TEXT NOT NULL, business TEXT NOT NULL, email TEXT NOT NULL,
    phone TEXT NOT NULL, industry TEXT NOT NULL, message TEXT NOT NULL,
    intent TEXT NOT NULL,
    stage TEXT NOT NULL DEFAULT 'New',
    attribution TEXT NOT NULL, consent TEXT NOT NULL,
    plan TEXT NOT NULL DEFAULT '', mrr_minor INTEGER,
    currency TEXT NOT NULL DEFAULT '', converted_at TEXT,
    notification_status TEXT NOT NULL DEFAULT 'pending',
    created_at TEXT NOT NULL, updated_at TEXT NOT NULL
);
CREATE TABLE IF NOT EXISTS milestones (
    id TEXT PRIMARY KEY, lead_id TEXT NOT NULL REFERENCES leads(id) ON DELETE CASCADE,
    event TEXT NOT NULL, occurred_at TEXT NOT NULL,
    value_minor INTEGER, currency TEXT,
    UNIQUE(lead_id, event)
);
CREATE TABLE IF NOT EXISTS stage_history (
    id INTEGER PRIMARY KEY, lead_id TEXT NOT NULL REFERENCES leads(id) ON DELETE CASCADE,
    stage TEXT NOT NULL, occurred_at TEXT NOT NULL
);
CREATE TABLE IF NOT EXISTS login_attempts (bucket TEXT NOT NULL, occurred_at INTEGER NOT NULL);
CREATE TABLE IF NOT EXISTS lead_acknowledgements (
    lead_id TEXT PRIMARY KEY REFERENCES leads(id) ON DELETE CASCADE,
    status TEXT NOT NULL DEFAULT 'pending', updated_at TEXT NOT NULL
);
CREATE INDEX IF NOT EXISTS login_bucket ON login_attempts(bucket, occurred_at);
CREATE INDEX IF NOT EXISTS leads_created ON leads(created_at);
