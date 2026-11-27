<?php
/** @var array<string,mixed> $values */
/** @var array<string,string> $errors */
$v = static fn(string $k): string => e((string) ($values[$k] ?? ''));
?>
<div class="card" style="margin-bottom: 24px;">
    <h2>Contact Management</h2>
    <p class="muted">Manage the contact details, phone numbers, email, and address displayed across the website header, footer, and contact page.</p>
</div>

<form method="post" action="<?= e(manage_url('contact-cms')) ?>" class="form-grid">
    <?= \Gl\Auth\Csrf::field() ?>
    <div class="col-main">
        <div class="card">
            <h2>Contact Details</h2>
            <label for="email">Email <span class="req">*</span></label>
            <input id="email" name="email" type="email" required value="<?= $v('email') ?>"><?= field_error($errors, 'email') ?>

            <div class="two-col">
                <div>
                    <label for="phone">Primary Phone <span class="req">*</span> <small class="muted">(digits only; +91 added automatically)</small></label>
                    <input id="phone" name="phone" type="text" inputmode="numeric" required value="<?= $v('phone') ?>"><?= field_error($errors, 'phone') ?>
                </div>
                <div>
                    <label for="whatsapp">WhatsApp Number <span class="req">*</span></label>
                    <input id="whatsapp" name="whatsapp" type="text" inputmode="numeric" required value="<?= $v('whatsapp') ?>"><?= field_error($errors, 'whatsapp') ?>
                </div>
            </div>

            <h2 style="margin-top: 24px;">Address Information</h2>
            <label for="address1">Address Line 1 <span class="req">*</span></label>
            <input id="address1" name="address1" type="text" maxlength="160" required value="<?= $v('address1') ?>"><?= field_error($errors, 'address1') ?>
            
            <label for="address2">Address Line 2</label>
            <input id="address2" name="address2" type="text" maxlength="160" value="<?= $v('address2') ?>">

            <div class="two-col">
                <div>
                    <label for="city">City <span class="req">*</span></label>
                    <input id="city" name="city" type="text" required value="<?= $v('city') ?>"><?= field_error($errors, 'city') ?>
                </div>
                <div>
                    <label for="state">State <span class="req">*</span></label>
                    <input id="state" name="state" type="text" required value="<?= $v('state') ?>"><?= field_error($errors, 'state') ?>
                </div>
                <div>
                    <label for="country">Country <span class="req">*</span></label>
                    <input id="country" name="country" type="text" required value="<?= $v('country') ?>"><?= field_error($errors, 'country') ?>
                </div>
                <div>
                    <label for="pincode">Pincode <span class="req">*</span></label>
                    <input id="pincode" name="pincode" type="text" inputmode="numeric" maxlength="6" required value="<?= $v('pincode') ?>"><?= field_error($errors, 'pincode') ?>
                </div>
            </div>

            <h2 style="margin-top: 24px;">Footer Description</h2>
            <label for="footerDescription">Footer Description <span class="req">*</span> <small class="muted">(Paragraph under the logo)</small></label>
            <textarea id="footerDescription" name="footerDescription" rows="4" maxlength="600" required><?= $v('footerDescription') ?></textarea><?= field_error($errors, 'footerDescription') ?>

            <button class="btn btn-primary" type="submit" style="margin-top: 20px;">Save Contact Details</button>
        </div>
    </div>
    <div class="col-side">
        <div class="card">
            <h3>Quick Actions</h3>
            <p class="muted small">Changes will reflect on the header, footer, and <code>/contact</code> page.</p>
            <a class="btn btn-secondary" href="<?= e(site_url('contact')) ?>" target="_blank" rel="noopener" style="display: block; text-align: center; margin-top: 12px;">View Live Contact Page</a>
        </div>
    </div>
</form>
