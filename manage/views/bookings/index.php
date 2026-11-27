<?php
/** @var array<int, array<string, mixed>> $bookings */
?>
<div class="card" style="margin-bottom: 24px; display: flex; justify-content: space-between; align-items: center;">
    <div>
        <h2 style="margin: 0 0 6px 0;">Guest Room Bookings</h2>
        <p class="muted" style="margin: 0;">Real-time booking inquiries submitted from the website booking popup.</p>
    </div>
    <div style="font-weight: 600; background: #eef2f6; padding: 8px 16px; border-radius: 6px;">
        Total Bookings: <?= count($bookings) ?>
    </div>
</div>

<div class="card" style="overflow-x: auto;">
    <table class="table" style="width: 100%; border-collapse: collapse; text-align: left;">
        <thead>
            <tr style="border-bottom: 2px solid #eee; background: #f8fafc;">
                <th style="padding: 12px;">Code</th>
                <th style="padding: 12px;">Guest Info</th>
                <th style="padding: 12px;">Room & Guests</th>
                <th style="padding: 12px;">Dates</th>
                <th style="padding: 12px;">Notes</th>
                <th style="padding: 12px;">Status</th>
                <th style="padding: 12px;">Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($bookings)): ?>
                <tr>
                    <td colspan="7" style="padding: 24px; text-align: center; color: #888;">No booking inquiries yet. Submissions from the website will appear here instantly.</td>
                </tr>
            <?php else: ?>
                <?php foreach ($bookings as $b): ?>
                    <tr style="border-bottom: 1px solid #eee;">
                        <td style="padding: 12px; font-weight: 700; color: #c5a880;"><?= e($b['booking_code'] ?? 'N/A') ?></td>
                        <td style="padding: 12px;">
                            <strong><?= e($b['full_name'] ?? '') ?></strong><br>
                            <small style="color: #666;"><i class="fas fa-phone"></i> <?= e($b['phone'] ?? '') ?></small><br>
                            <small style="color: #666;"><i class="fas fa-envelope"></i> <?= e($b['email'] ?? '') ?></small>
                        </td>
                        <td style="padding: 12px;">
                            <?= e($b['room_type'] ?? '') ?><br>
                            <small style="color: #666;">Guests: <?= e((string)($b['guests'] ?? 1)) ?></small>
                        </td>
                        <td style="padding: 12px; font-size: 13px;">
                            <strong>In:</strong> <?= e($b['checkin_date'] ?? '') ?><br>
                            <strong>Out:</strong> <?= e($b['checkout_date'] ?? '') ?>
                        </td>
                        <td style="padding: 12px; font-size: 13px; max-width: 200px;"><?= e($b['notes'] ?? '—') ?></td>
                        <td style="padding: 12px;">
                            <?php
                                $status = $b['status'] ?? 'pending';
                                $badgeColor = $status === 'approved' ? '#28a745' : ($status === 'cancelled' ? '#dc3545' : '#ffc107');
                                $textColor = $status === 'pending' ? '#333' : '#fff';
                            ?>
                            <span style="background: <?= $badgeColor ?>; color: <?= $textColor ?>; padding: 4px 10px; border-radius: 12px; font-size: 12px; font-weight: 600; text-transform: uppercase;">
                                <?= e($status) ?>
                            </span>
                        </td>
                        <td style="padding: 12px;">
                            <div style="display: flex; gap: 6px;">
                                <?php if ($status !== 'approved'): ?>
                                    <a href="<?= e(manage_url('bookings?action=status&id=' . urlencode($b['id']) . '&val=approved')) ?>" class="btn btn-sm btn-success" style="background:#28a745; color:#fff; padding:4px 8px; font-size:11px; text-decoration:none; border-radius:4px;">Approve</a>
                                <?php endif; ?>
                                <?php if ($status !== 'cancelled'): ?>
                                    <a href="<?= e(manage_url('bookings?action=status&id=' . urlencode($b['id']) . '&val=cancelled')) ?>" class="btn btn-sm btn-warning" style="background:#e0a800; color:#fff; padding:4px 8px; font-size:11px; text-decoration:none; border-radius:4px;">Cancel</a>
                                <?php endif; ?>
                                <a href="<?= e(manage_url('bookings?action=delete&id=' . urlencode($b['id']))) ?>" onclick="return confirm('Delete this booking record?');" class="btn btn-sm btn-danger" style="background:#dc3545; color:#fff; padding:4px 8px; font-size:11px; text-decoration:none; border-radius:4px;">Delete</a>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>
</div>
