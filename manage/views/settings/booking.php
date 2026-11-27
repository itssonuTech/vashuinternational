<?php
/** @var array<string,mixed> $values */
/** @var array<string,string> $errors */
?>
<div class="tabs">
    <a href="<?= e(manage_url('settings/contact')) ?>">Contact details</a>
    <a class="active" href="<?= e(manage_url('settings/booking')) ?>">Booking</a>
</div>
<form method="post" action="<?= e(manage_url('settings/booking')) ?>" class="form-grid">
    <?= \Gl\Auth\Csrf::field() ?>
    <div class="col-main">
        <div class="card">
            <label for="url">Booking engine URL <span class="req">*</span></label>
            <input id="url" name="url" type="url" required value="<?= e((string) $values['url']) ?>"><?= field_error($errors, 'url') ?>
            <p class="muted small">Every “Book Now” button in the header, mobile bar and room cards opens this link in a new tab.</p>

            <label for="priceDisclaimer">Display-price disclaimer <span class="req">*</span></label>
            <input id="priceDisclaimer" name="priceDisclaimer" type="text" maxlength="160" required value="<?= e((string) $values['priceDisclaimer']) ?>"><?= field_error($errors, 'priceDisclaimer') ?>
            <p class="muted small">Shown to editors in the room form. (Not printed on the public site unless you decide to.)</p>

            <button class="btn btn-primary btn-inline" type="submit">Save booking settings</button>
        </div>
    </div>
</form>
