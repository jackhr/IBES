-- site/0002_vehicles_image.sql — each vehicle's photo file, uploaded in the admin.
-- Photos live in public/uploads/vehicles/700/<image> (and the full size in .../original/).
-- The old site served them from public/gallery/: image_filename when set, otherwise <slug>.avif. Existing
-- vehicles keep that file name (app/bin/import-vehicle-photos.php copies the files across).

ALTER TABLE vehicles ADD COLUMN image VARCHAR(191) NULL;

UPDATE vehicles SET image = COALESCE(NULLIF(image_filename, ''), CONCAT(slug, '.avif')) WHERE image IS NULL;
