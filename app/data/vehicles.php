<?php

declare(strict_types=1);

use Core\Db;

/*
 * Vehicles, as shown on the home page ("Our Fleet"). Bookings are taken by HQ Rentals (the Book Now page), so
 * the prices here are only what the home page shows: keep them in step with the HQ portal.
 */

/** URL of a vehicle's photo (public/uploads/vehicles/700/<image>). */
function vehicle_image_url(array $vehicle): string
{
    $image = (string) ($vehicle['image'] ?? '');
    return $image === '' ? asset('img/logo.avif') : upload('vehicles/700/' . $image);
}

/** Vehicles shown on the home page, in their landing order. */
function vehicles_for_landing(): array
{
    return Db::all('SELECT * FROM vehicles WHERE showing = 1 AND landing_order IS NOT NULL ORDER BY landing_order ASC');
}

function vehicle_find(int $id): ?array
{
    return Db::one('SELECT * FROM vehicles WHERE id = ?', [$id]);
}

/** A vehicle that is shown on the site (ticked "Showing" in the admin), or null. */
function vehicle_find_bookable(int $id): ?array
{
    return Db::one('SELECT * FROM vehicles WHERE id = ? AND showing = 1', [$id]);
}

/**
 * The vehicle an old /gallery/<file> address showed: the old site found the photo from image_filename, or
 * <slug>.avif. Null when no vehicle matches.
 */
function vehicle_by_old_image(string $file): ?array
{
    $slug = preg_replace('/\.[a-z0-9]+$/i', '', $file);
    return Db::one('SELECT * FROM vehicles WHERE image_filename = ? OR slug = ? ORDER BY image_filename = ? DESC LIMIT 1', [$file, $slug, $file]);
}
