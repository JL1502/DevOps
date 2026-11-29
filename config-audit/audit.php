<?php
/*
 * Laboratory 9 configuration audit. Run INSIDE the Laravel app container.
 * Usage: php audit.php [path-to-baseline]
 * Prints "<check> PASS|FAIL|UNVERIFIED". Exit code 1 if a required check fails.
 * Never prints APP_KEY, passwords, raw env values or cached config.
 */
$root = getcwd();                                  // run from the Laravel root
$baselineFile = $argv[1] ?? __DIR__ . '/baseline.example';
$base = [];
foreach (file($baselineFile, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) as $line) {
    if ($line[0] === '#' || strpos($line, '=') === false) continue;
    [$k, $v] = explode('=', $line, 2);
    $base[trim($k)] = trim($v);
}

require $root . '/vendor/autoload.php';
$app = require $root . '/bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

$failed = false;
function out(string $name, string $status, bool $required = true): void {
    global $failed;
    echo str_pad($name, 28) . $status . PHP_EOL;
    if ($status === 'FAIL' && $required) $failed = true;
}
function wantBool(string $v): bool { return strtolower($v) === 'true'; }

// Effective settings through config(), not raw env()
out('environment_label', config('app.env') === $base['app_env'] ? 'PASS' : 'FAIL');
out('debug_off', config('app.debug') === wantBool($base['app_debug']) ? 'PASS' : 'FAIL');
out('app_key_present', strlen((string) config('app.key')) > 0 ? 'PASS' : 'FAIL'); // presence only

// Writable paths: writable by this service account, no world-write bit
$okPaths = true;
foreach (explode(',', $base['writable_paths']) as $p) {
    $full = $root . '/' . trim($p);
    $perm = is_dir($full) ? (fileperms($full) & 0777) : null;
    if ($perm === null || !is_writable($full)) $okPaths = false;
    if ($perm !== null && wantBool($base['writable_no_world_write']) && ($perm & 0002)) $okPaths = false;
}
out('writable_paths', $okPaths ? 'PASS' : 'FAIL');

// Service identity must not be root
$uid = function_exists('posix_geteuid') ? posix_geteuid() : null;
out('service_user_not_root', $uid === null ? 'UNVERIFIED' : ($uid !== 0 ? 'PASS' : 'FAIL'));

// Informational: is the configuration cached?
out('config_cache_present', file_exists($root . '/bootstrap/cache/config.php') ? 'PASS' : 'UNVERIFIED', false);

// Controls that cannot be seen from inside the app container
out('document_root', 'UNVERIFIED', false);          // check nginx on the web container
out('database_access_scope', 'UNVERIFIED', false);  // needs MySQL grants / network view
out('exposed_services', 'UNVERIFIED', false);       // check docker ps / host ports

exit($failed ? 1 : 0);
