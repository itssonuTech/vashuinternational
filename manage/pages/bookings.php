<?php

declare(strict_types=1);

use Gl\Support\BookingStorage;

$action = $_GET['action'] ?? '';
$id = $_GET['id'] ?? '';

if ($action === 'status' && $id !== '' && isset($_GET['val'])) {
    BookingStorage::updateStatus($id, (string)$_GET['val']);
    flash_set('success', 'Booking status updated successfully.');
    redirect('bookings');
}

if ($action === 'delete' && $id !== '') {
    BookingStorage::delete($id);
    flash_set('success', 'Booking record deleted.');
    redirect('bookings');
}

$bookings = BookingStorage::all();

render('bookings/index', [
    'title' => 'Room Bookings',
    'active' => 'bookings',
    'bookings' => $bookings,
]);
