<?php
// Development/test router only; production Apache uses .htaccess.
$path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
if (preg_match('~^/(includes|migrations|scripts|tests|docs)(/|$)|/\.|\.(sqlite|db)~', $path)) { http_response_code(403); return; }
$root = realpath(__DIR__ . '/..');
$file = $root . ($path === '/' ? '/index.php' : $path);
if (is_dir($file)) $file .= '/index.php';
if (!is_file($file) && is_file($file . '.php')) $file .= '.php';
$real = realpath($file);
if (!$real || strpos($real, $root . '/') !== 0) { http_response_code(404); return; }
if (substr($real, -4) !== '.php') return false;
$_SERVER['SCRIPT_NAME'] = substr($real, strlen($root));
require $real;
