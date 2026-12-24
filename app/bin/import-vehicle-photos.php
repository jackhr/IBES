<?php

declare(strict_types=1);

/*
 * One-off: put each vehicle's photo from the old site into public/uploads/vehicles/, where this version keeps them:
 *
 *   gallery/<image>  →  public/uploads/vehicles/700/<image>        (shown on the site)
 *                    →  public/uploads/vehicles/original/<image>   (kept as the original)
 *
 * <image> is vehicles.image (set by migration 0002 from the old image_filename, or <slug>.avif). The same file goes
 * to both folders; photos uploaded later in the admin are resized and saved as AVIF.
 *
 * Run it after `php core/bin/migrate.php`. It then checks every vehicle has its photo. Safe to run again: files
 * already there are left alone (use --force to replace them).
 *
 *   php app/bin/import-vehicle-photos.php [--dry-run] [--force]                        from the live site (default)
 *   php app/bin/import-vehicle-photos.php /path/to/gallery [--dry-run] [--force]       from a folder on this server
 *
 * From the live site: downloads https://www.ibescarrental.com/gallery/<image> (the old site, so run it before
 * production is switched over). From a folder: give the old site's public/gallery/ folder. Nothing at the
 * source is changed.
 */

if (PHP_SAPI !== 'cli') {   // command line only, never over the web
    http_response_code(404);
    exit;
}

require dirname(__DIR__) . '/bootstrap.php';

use Core\Db;

$args = array_slice($argv, 1);
$dryRun = in_array('--dry-run', $args, true);
$force = in_array('--force', $args, true);
$paths = array_values(array_filter($args, static fn (string $a): bool => !str_starts_with($a, '--')));
if (count($paths) > 1) {
    fwrite(STDERR, "Usage: php app/bin/import-vehicle-photos.php [/path/to/gallery] [--dry-run] [--force]\n");
    exit(1);
}
$folder = $paths[0] ?? null;
if ($folder !== null && !is_dir($folder)) {
    fwrite(STDERR, "No folder at $folder\n");
    exit(1);
}

try {
    $vehicles = Db::all('SELECT id, name, showing, image FROM vehicles ORDER BY id');
} catch (Throwable $e) {
    echo "Could not read the vehicles table (" . $e->getMessage() . "). Has `php core/bin/migrate.php` been run?\n";
    exit(1);
}

$to = BASE_PATH . '/public/uploads/vehicles';
$copied = 0;
$skipped = 0;
$problems = 0;

/** The photo's bytes, or null. */
$fetch = static function (string $image) use ($folder): ?string {
    if ($folder !== null) {
        $file = rtrim($folder, '/') . '/' . $image;
        return is_file($file) ? (string) file_get_contents($file) : null;
    }
    $curl = curl_init('https://www.ibescarrental.com/gallery/' . rawurlencode($image));
    curl_setopt_array($curl, [CURLOPT_RETURNTRANSFER => true, CURLOPT_FOLLOWLOCATION => true, CURLOPT_TIMEOUT => 60,
        CURLOPT_USERAGENT => 'import-vehicle-photos']);
    $body = curl_exec($curl);
    $status = (int) curl_getinfo($curl, CURLINFO_HTTP_CODE);
    $type = (string) curl_getinfo($curl, CURLINFO_CONTENT_TYPE);
    return is_string($body) && $status === 200 && str_starts_with($type, 'image/') ? $body : null;
};

foreach ($vehicles as $v) {
    $image = (string) ($v['image'] ?? '');
    if ($image === '' || !preg_match('/^[A-Za-z0-9._-]+\.(avif|webp|jpe?g|png)$/i', $image)) {
        continue;   // reported below
    }
    $targets = array_filter(["$to/700/$image", "$to/original/$image"], static fn (string $t): bool => $force || !is_file($t));
    if ($targets === []) {
        echo "exists   $image\n";
        $skipped++;
        continue;
    }
    if ($dryRun && $folder === null) {
        echo "would download $image\n";
        continue;
    }
    $bytes = $fetch($image);
    if ($bytes === null || strlen($bytes) < 1024) {
        echo "PROBLEM  $image was not found at the source\n";
        $problems++;
        continue;
    }
    foreach ($targets as $target) {
        echo ($dryRun ? 'would copy ' : 'copy     ') . "$image → " . substr($target, strlen(BASE_PATH) + 1) . "\n";
        if ($dryRun) {
            continue;
        }
        if (!is_dir(dirname($target)) && !mkdir(dirname($target), 0755, true)) {
            fwrite(STDERR, 'Could not create ' . dirname($target) . "\n");
            exit(1);
        }
        file_put_contents($target, $bytes);
        chmod($target, 0644);
        $copied++;
    }
}

echo "\n" . ($dryRun ? 'Would copy' : 'Copied') . " $copied, already there $skipped, problems $problems.\n\n";

$missing = 0;
foreach ($vehicles as $v) {
    $image = (string) ($v['image'] ?? '');
    $ok = $image !== '' && is_file("$to/700/$image");
    printf("%-3s %-28s %-28s %s\n", $v['id'], $v['name'] . ($v['showing'] ? '' : ' (hidden)'), $image ?: '(no image set)', $ok ? 'OK' : ($dryRun ? 'not yet' : 'MISSING'));
    $missing += $ok ? 0 : 1;
}
if (!$dryRun) {
    echo $missing === 0
        ? "\nAll vehicles have a photo.\n"
        : "\n$missing vehicle(s) have no photo: upload one in the admin (Vehicles → the vehicle → Photo).\n";
}
exit($problems > 0 || (!$dryRun && $missing > 0) ? 1 : 0);
