<?php

declare(strict_types=1);

/*
 * Run once on the old live database, before php core/bin/migrate.php. The old site's Laravel admin kept its
 * accounts in admin_users (and logins in admin_api_tokens); the new admin's admin_users table has the same name
 * but other columns, so migrate would fail on it. This renames the two old tables to laravel_admin_users and
 * laravel_admin_api_tokens. Nothing is deleted. The old accounts do not carry over: create new ones with
 * php core/bin/create-admin.php.
 *
 *   php app/bin/retire-laravel-admin.php            # does it
 *   php app/bin/retire-laravel-admin.php --dry-run  # only says what it would do
 */

if (PHP_SAPI !== 'cli') {   // command line only, never over the web
    http_response_code(404);
    exit;
}

require dirname(__DIR__) . '/bootstrap.php';

use Core\Db;

$dryRun = in_array('--dry-run', $argv, true);
$columns = static fn (string $table): array => array_column(
    Db::all('SELECT COLUMN_NAME FROM information_schema.COLUMNS WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = ?', [$table]),
    'COLUMN_NAME'
);
$exists = static fn (string $table): bool => $columns($table) !== [];

$adminColumns = $columns('admin_users');
if ($adminColumns === []) {
    echo "There is no admin_users table: nothing to do.\n";
    exit(0);
}
if (!in_array('username', $adminColumns, true) || in_array('name', $adminColumns, true)) {
    echo "admin_users is already the new admin's table: nothing to do.\n";
    exit(0);
}

$renames = [];
foreach (['admin_users' => 'laravel_admin_users', 'admin_api_tokens' => 'laravel_admin_api_tokens'] as $from => $to) {
    if (!$exists($from)) {
        continue;
    }
    if ($exists($to)) {
        fwrite(STDERR, "Both $from and $to exist. Stop: sort that out by hand first.\n");
        exit(1);
    }
    $renames[] = "`$from` TO `$to`";
    echo ($dryRun ? 'Would rename ' : 'Renaming ') . "$from to $to\n";
}
if (!$dryRun) {
    Db::exec('RENAME TABLE ' . implode(', ', $renames));
    echo "Done. Next: php core/bin/migrate.php\n";
}
