<?php
/** @var array<string,mixed> $vehicle */
$isNew = $vehicle['id'] === null;
$action = $isNew ? '/admin/vehicles' : '/admin/vehicles/' . $vehicle['id'];
$check = static fn (string $f): string => (int) $vehicle[$f] === 1 ? ' checked' : '';
?>
<p><a href="/admin/vehicles">← All vehicles</a></p>
<section class="card">
    <h1><?= $isNew ? 'New vehicle' : e($vehicle['name']) ?></h1>
    <form method="post" action="<?= e($action) ?>" enctype="multipart/form-data">
        <?= csrf_field() ?>
        <div class="vehicle-form">
            <div>
                <div class="grid">
                    <label>Name <input type="text" name="name" value="<?= e($vehicle['name']) ?>" maxlength="30" required></label>
                    <label>Type (sedan, suv, hatchback…) <input type="text" name="type" value="<?= e($vehicle['type']) ?>" maxlength="20" required></label>
                    <label>Price per day (US$) <input type="number" name="base_price_USD" value="<?= e($vehicle['base_price_USD']) ?>" min="0" step="0.01" required></label>
                    <label>Price per day (EC$) <input type="number" name="base_price_XCD" value="<?= e($vehicle['base_price_XCD']) ?>" min="0" step="0.01" required></label>
                    <label>Collision insurance per day (US$) <input type="number" name="insurance" value="<?= e($vehicle['insurance']) ?>" min="0" max="127" required></label>
                    <label>Seats <input type="number" name="people" value="<?= e($vehicle['people']) ?>" min="1" max="127" required></label>
                    <label>Bags <input type="number" name="bags" value="<?= e($vehicle['bags']) ?>" min="0" max="99"></label>
                    <label>Doors <input type="number" name="doors" value="<?= e($vehicle['doors']) ?>" min="1" max="127" required></label>
                </div>
                <?php if (!$isNew): ?>
                    <p class="muted"><?= $vehicle['landing_order'] !== null ? e('On the home page, position ' . $vehicle['landing_order'] . '.') : 'Not on the home page.' ?> <a href="/admin/vehicles">Change it on the Vehicles page</a> (★, and drag to reorder).</p>
                <?php endif; ?>
                <div class="checks">
                    <label class="check"><input type="checkbox" name="showing" value="1"<?= $check('showing') ?>> Showing (on the site; untick to hide it everywhere)</label>
                    <label class="check"><input type="checkbox" name="ac" value="1"<?= $check('ac') ?>> Air conditioning</label>
                    <label class="check"><input type="checkbox" name="4wd" value="1"<?= $check('4wd') ?>> 4WD</label>
                    <label class="check"><input type="checkbox" name="manual" value="1"<?= $check('manual') ?>> Manual transmission</label>
                </div>
            </div>
            <div class="photo-field">
                <span class="label">Photo</span>
                <img class="photo-preview" src="<?= e(vehicle_image_url($vehicle)) ?>" alt="" data-preview-for="photo">
                <label class="file-button">Choose a new photo
                    <input type="file" id="photo" name="photo" accept="image/jpeg,image/png,image/webp,image/avif">
                </label>
                <span class="muted">JPEG, PNG, WebP or AVIF; it is saved as AVIF. A car on a white background, about 700 pixels wide, looks best.</span>
            </div>
        </div>
        <button type="submit"><?= $isNew ? 'Add vehicle' : 'Save' ?></button>
    </form>
</section>
