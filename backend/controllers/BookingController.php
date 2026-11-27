<?php

declare(strict_types=1);

namespace Backend\Controllers;

use Database\Connection;
use PDO;
use Throwable;

final class BookingController
{
    /**
     * Handle room booking creation: MySQL save + Email alert + WhatsApp trigger link
     * @param array<string, mixed> $data
     * @return array<string, mixed>
     */
    public static function create(array $data): array
    {
        $fullName = trim((string)($data['full_name'] ?? $data['name'] ?? ''));
        $phone = trim((string)($data['phone'] ?? ''));
        $email = trim((string)($data['email'] ?? ''));
        $checkin = trim((string)($data['checkin_date'] ?? $data['check_in'] ?? ''));
        $checkout = trim((string)($data['checkout_date'] ?? $data['check_out'] ?? ''));
        $roomType = trim((string)($data['room_type'] ?? 'Deluxe Room'));
        $guests = (int)($data['guests'] ?? 1);
        $notes = trim((string)($data['notes'] ?? ''));

        if ($fullName === '' || $phone === '' || $email === '' || $checkin === '' || $checkout === '') {
            return [
                'success' => false,
                'message' => 'Please fill in all required fields (Name, Phone, Email, Check-in, Check-out).'
            ];
        }

        $bookingCode = 'VIH-' . strtoupper(substr(uniqid(), -6));
        $createdAt = date('Y-m-d H:i:s');
        $status = 'pending';

        // 1. Save directly to MySQL database via PDO
        try {
            require_once dirname(__DIR__, 2) . '/database/connection.php';
            $pdo = Connection::get();
            $stmt = $pdo->prepare(
                "INSERT INTO bookings (booking_code, full_name, phone, email, checkin_date, checkout_date, room_type, guests, notes, status, created_at)
                 VALUES (:code, :name, :phone, :email, :checkin, :checkout, :room, :guests, :notes, :status, :created_at)"
            );
            $stmt->execute([
                ':code' => $bookingCode,
                ':name' => $fullName,
                ':phone' => $phone,
                ':email' => $email,
                ':checkin' => $checkin,
                ':checkout' => $checkout,
                ':room' => $roomType,
                ':guests' => $guests,
                ':notes' => $notes,
                ':status' => $status,
                ':created_at' => $createdAt,
            ]);
        } catch (Throwable $e) {
            // Also mirror to core BookingStorage for seamless fallback
            if (class_exists('\\Gl\\Support\\BookingStorage')) {
                \Gl\Support\BookingStorage::create([
                    'full_name' => $fullName,
                    'phone' => $phone,
                    'email' => $email,
                    'checkin_date' => $checkin,
                    'checkout_date' => $checkout,
                    'room_type' => $roomType,
                    'guests' => $guests,
                    'notes' => $notes,
                ]);
            }
        }

        // 2. Email Notification to Hotel Admin (Vashuinternational97@gmail.com)
        $adminEmail = 'Vashuinternational97@gmail.com';
        $subject = "New Room Booking [{$bookingCode}] - Vashu International Hotel";
        $emailContent = "New Room Booking Received at Vashu International Hotel:\n\n"
            . "Booking Code : {$bookingCode}\n"
            . "Guest Name   : {$fullName}\n"
            . "Phone        : {$phone}\n"
            . "Email        : {$email}\n"
            . "Room Category: {$roomType}\n"
            . "Guests       : {$guests}\n"
            . "Check-In     : {$checkin}\n"
            . "Check-Out    : {$checkout}\n"
            . "Special Notes: {$notes}\n"
            . "Received At  : " . date('d M Y, h:i A') . "\n";

        $headers = "From: reservations@vashuinternationalhotel.com\r\n"
            . "Reply-To: {$email}\r\n"
            . "X-Mailer: PHP/" . phpversion();

        @mail($adminEmail, $subject, $emailContent, $headers);

        // 3. WhatsApp Instant Chat / Trigger URL (9973886801)
        $waPhone = '919973886801';
        $waMessage = "Hello Vashu International Hotel, I have submitted a booking inquiry:\n"
            . "Booking Code: {$bookingCode}\n"
            . "Name: {$fullName}\n"
            . "Room: {$roomType}\n"
            . "Dates: {$checkin} to {$checkout}\n"
            . "Guests: {$guests}";

        $whatsappUrl = "https://wa.me/{$waPhone}?text=" . urlencode($waMessage);

        return [
            'success' => true,
            'message' => 'Thank you! Your room booking request has been submitted successfully. Our front desk team will contact you shortly.',
            'booking_code' => $bookingCode,
            'whatsapp_url' => $whatsappUrl,
        ];
    }
}
