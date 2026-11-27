<?php
/** @var array<int, array<string, mixed>> $bookings */
?>
<div class="card" style="margin-bottom: 24px; display: flex; justify-content: space-between; align-items: center; background: #161616; border: 1px solid rgba(229,185,76,0.28);">
    <div>
        <h2 style="margin: 0 0 6px 0; color: #FFFFFF;">Guest Room Bookings</h2>
        <p class="muted" style="margin: 0; color: #A8A8A8;">Real-time booking inquiries submitted from the website booking popup (100% MySQL connected).</p>
    </div>
    <div style="font-weight: 700; background: #1F1C14; color: #E5B94C; border: 1px solid rgba(229,185,76,0.35); padding: 8px 18px; border-radius: 20px; font-size: 13.5px;">
        Total Bookings: <?= count($bookings) ?>
    </div>
</div>

<div class="card" style="overflow-x: auto; background: #161616; border: 1px solid rgba(229,185,76,0.28);">
    <table class="table" style="width: 100%; border-collapse: collapse; text-align: left;">
        <thead>
            <tr style="border-bottom: 1px solid rgba(229,185,76,0.28); background: #1C1C1C;">
                <th style="padding: 14px 12px; color: #E5B94C;">Code</th>
                <th style="padding: 14px 12px; color: #E5B94C;">Guest Info</th>
                <th style="padding: 14px 12px; color: #E5B94C;">Room & Guests</th>
                <th style="padding: 14px 12px; color: #E5B94C;">Dates</th>
                <th style="padding: 14px 12px; color: #E5B94C;">Notes</th>
                <th style="padding: 14px 12px; color: #E5B94C;">Status</th>
                <th style="padding: 14px 12px; color: #E5B94C;">Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($bookings)): ?>
                <tr>
                    <td colspan="7" style="padding: 32px; text-align: center; color: #888;">No booking inquiries yet. Submissions from the website will appear here instantly.</td>
                </tr>
            <?php else: ?>
                <?php foreach ($bookings as $b): ?>
                    <tr style="border-bottom: 1px solid rgba(255,255,255,0.07);">
                        <td style="padding: 14px 12px; font-weight: 700; color: #E5B94C;"><?= e($b['booking_code'] ?? 'N/A') ?></td>
                        <td style="padding: 14px 12px;">
                            <strong style="color: #FFFFFF; font-size: 14px;"><?= e($b['full_name'] ?? '') ?></strong><br>
                            <small style="color: #CFCFCF;"><i class="fas fa-phone" style="color: #E5B94C;"></i> <?= e($b['phone'] ?? '') ?></small><br>
                            <small style="color: #CFCFCF;"><i class="fas fa-envelope" style="color: #E5B94C;"></i> <?= e($b['email'] ?? '') ?></small>
                        </td>
                        <td style="padding: 14px 12px; color: #FFFFFF;">
                            <strong><?= e($b['room_type'] ?? '') ?></strong><br>
                            <small style="color: #A8A8A8;">Guests: <?= e((string)($b['guests'] ?? 1)) ?></small>
                        </td>
                        <td style="padding: 14px 12px; font-size: 13px; color: #D8D8D8;">
                            <strong style="color: #FFFFFF;">In:</strong> <?= e($b['checkin_date'] ?? '') ?><br>
                            <strong style="color: #FFFFFF;">Out:</strong> <?= e($b['checkout_date'] ?? '') ?>
                        </td>
                        <td style="padding: 14px 12px; font-size: 13px; max-width: 200px; color: #BDBDBD;"><?= e($b['notes'] ?? '—') ?></td>
                        <td style="padding: 14px 12px;">
                            <?php
                                $status = $b['status'] ?? 'pending';
                                $badgeBg = $status === 'approved' ? 'rgba(34, 197, 94, 0.2)' : ($status === 'cancelled' ? 'rgba(239, 68, 68, 0.2)' : 'rgba(229, 185, 76, 0.2)');
                                $badgeBorder = $status === 'approved' ? '1px solid rgba(34, 197, 94, 0.4)' : ($status === 'cancelled' ? '1px solid rgba(239, 68, 68, 0.4)' : '1px solid rgba(229, 185, 76, 0.4)');
                                $textColor = $status === 'approved' ? '#4ade80' : ($status === 'cancelled' ? '#f87171' : '#E5B94C');
                            ?>
                            <span style="background: <?= $badgeBg ?>; border: <?= $badgeBorder ?>; color: <?= $textColor ?>; padding: 4px 12px; border-radius: 12px; font-size: 11px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.5px;">
                                <?= e($status) ?>
                            </span>
                        </td>
                        <td style="padding: 14px 12px;">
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
