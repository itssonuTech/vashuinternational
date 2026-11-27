<?php
/** @var array<string,mixed> $values */
/** @var array<string,string> $errors */
$v = static fn(string $k): string => e((string) ($values[$k] ?? ''));
?>
<div class="tabs">
    <a class="active" href="<?= e(manage_url('settings/contact')) ?>">Contact details</a>
    <a href="<?= e(manage_url('settings/booking')) ?>">Booking</a>
</div>
<form method="post" action="<?= e(manage_url('settings/contact')) ?>" class="form-grid">
    <?= \Gl\Auth\Csrf::field() ?>
    <div class="col-main">
        <div class="card">
            <h2>Contact</h2>
            <p class="muted small">Rendered in the header, footer, contact page, policy, wedding and meeting pages.</p>
            <label for="email">Email <span class="req">*</span></label>
            <input id="email" name="email" type="email" required value="<?= $v('email') ?>"><?= field_error($errors, 'email') ?>

            <div class="two-col">
                <div>
                    <label for="phone">Primary phone <span class="req">*</span> <small class="muted">(digits only; +91 added on site)</small></label>
                    <input id="phone" name="phone" type="text" inputmode="numeric" required value="<?= $v('phone') ?>"><?= field_error($errors, 'phone') ?>
                </div>
                <div>
                    <label for="whatsapp">WhatsApp number <span class="req">*</span></label>
                    <input id="whatsapp" name="whatsapp" type="text" inputmode="numeric" required value="<?= $v('whatsapp') ?>"><?= field_error($errors, 'whatsapp') ?>
                </div>
            </div>

            <h2>Address</h2>
            <label for="address1">Address line 1 <span class="req">*</span></label>
            <input id="address1" name="address1" type="text" maxlength="160" required value="<?= $v('address1') ?>"><?= field_error($errors, 'address1') ?>
            <label for="address2">Address line 2</label>
            <input id="address2" name="address2" type="text" maxlength="160" value="<?= $v('address2') ?>">
            <div class="two-col">
                <div><label for="city">City <span class="req">*</span></label><input id="city" name="city" type="text" required value="<?= $v('city') ?>"><?= field_error($errors, 'city') ?></div>
                <div><label for="state">State <span class="req">*</span></label><input id="state" name="state" type="text" required value="<?= $v('state') ?>"><?= field_error($errors, 'state') ?></div>
                <div><label for="country">Country <span class="req">*</span></label><input id="country" name="country" type="text" required value="<?= $v('country') ?>"><?= field_error($errors, 'country') ?></div>
                <div><label for="pincode">Pincode <span class="req">*</span></label><input id="pincode" name="pincode" type="text" inputmode="numeric" maxlength="6" required value="<?= $v('pincode') ?>"><?= field_error($errors, 'pincode') ?></div>
            </div>

            <h2>Footer</h2>
            <label for="footerDescription">Footer description <span class="req">*</span> <small class="muted">(paragraph under the logo, 20–600 chars)</small></label>
            <textarea id="footerDescription" name="footerDescription" rows="4" maxlength="600" required><?= $v('footerDescription') ?></textarea><?= field_error($errors, 'footerDescription') ?>

            <button class="btn btn-primary btn-inline" type="submit">Save contact details</button>
        </div>
    </div>
    <div class="col-side">
        <div class="card">
            <h2>Preview</h2>
            <p><strong>Header:</strong> <?= $v('email') ?> · +91 <?= $v('phone') ?></p>
            <p><strong>Footer address:</strong> <?= $v('address1') ?> <?= $v('address2') ?> <?= $v('city') ?> <?= $v('state') ?> <?= $v('country') ?> <?= $v('pincode') ?></p>
            <p><strong>Phones:</strong> +91 <?= $v('phone') ?> · +91 <?= $v('whatsapp') ?></p>
            <p><strong>WhatsApp button:</strong> wa.me/+91<?= $v('whatsapp') ?></p>
        </div>
    </div>
</form>
