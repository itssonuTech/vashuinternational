<?php

declare(strict_types=1);

namespace Gl\Support;

final class BookingStorage
{
    private static string $file = __DIR__ . '/../../storage/content/bookings.json';

    public static function all(): array
    {
        if (!file_exists(self::$file)) {
            return [];
        }
        $data = json_decode((string)file_get_contents(self::$file), true);
        return is_array($data) ? $data : [];
    }

    public static function create(array $booking): array
    {
        $all = self::all();
        $booking['id'] = 'bk_' . bin2hex(random_bytes(6));
        $booking['booking_code'] = 'VIH-' . strtoupper(substr(uniqid(), -6));
        $booking['status'] = $booking['status'] ?? 'pending';
        $booking['created_at'] = date('Y-m-d H:i:s');

        array_unshift($all, $booking);
        file_put_contents(self::$file, json_encode($all, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES));

        // Attempt MySQL insertion if MySQL available
        try {
            if (class_exists('\\Gl\\Support\\Database')) {
                $pdo = Database::pdo();
                $st = $pdo->prepare(
                    "INSERT INTO bookings (booking_code, full_name, phone, email, checkin_date, checkout_date, room_type, guests, notes, status, created_at)
                     VALUES (:code, :name, :phone, :email, :checkin, :checkout, :room, :guests, :notes, :status, NOW())"
                );
                $st->execute([
                    ':code' => $booking['booking_code'],
                    ':name' => $booking['full_name'],
                    ':phone' => $booking['phone'],
                    ':email' => $booking['email'],
                    ':checkin' => $booking['checkin_date'],
                    ':checkout' => $booking['checkout_date'],
                    ':room' => $booking['room_type'],
                    ':guests' => (int)$booking['guests'],
                    ':notes' => $booking['notes'] ?? '',
                    ':status' => $booking['status'],
                ]);
            }
        } catch (\Throwable) {
            // Silently fallback to JSON file storage
        }

        return $booking;
    }

    public static function updateStatus(string $id, string $status): bool
    {
        $all = self::all();
        $updated = false;
        foreach ($all as &$b) {
            if ($b['id'] === $id || ($b['booking_code'] ?? '') === $id) {
                $b['status'] = $status;
                $updated = true;
                break;
            }
        }
        if ($updated) {
            file_put_contents(self::$file, json_encode($all, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES));
        }
        return $updated;
    }

    public static function delete(string $id): bool
    {
        $all = self::all();
        $filtered = array_values(array_filter($all, fn($b) => $b['id'] !== $id && ($b['booking_code'] ?? '') !== $id));
        file_put_contents(self::$file, json_encode($filtered, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES));
        return true;
    }
}
