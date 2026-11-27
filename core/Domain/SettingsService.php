<?php

declare(strict_types=1);

namespace Gl\Domain;

use Gl\Contracts\SettingsRepository;
use Gl\Repositories\RepositoryFactory;

final class SettingsService
{
    public static function defaultBookingUrl(): string
    {
        $host = $_SERVER['HTTP_HOST'] ?? 'localhost:8001';
        $scheme = (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on') ? 'https' : 'http';
        return "{$scheme}://{$host}/#booking";
    }

    private SettingsRepository $repo;

    public function __construct(?SettingsRepository $repo = null)
    {
        $this->repo = $repo ?? RepositoryFactory::settings();
    }

    /** @return array<string, mixed> */
    public function contact(): array
    {
        $c = $this->repo->get('contact', []);
        return is_array($c) ? $c + self::contactDefaults() : self::contactDefaults();
    }

    /** @return array<string, mixed> */
    public function booking(): array
    {
        $b = $this->repo->get('booking', []);
        $b = is_array($b) ? $b : [];
        return $b + [
            'url' => self::defaultBookingUrl(),
            'priceDisclaimer' => 'Indicative display price only. Final rate is shown on the booking engine.',
        ];
    }

    public function bookingUrl(): string
    {
        $url = (string) ($this->booking()['url'] ?? '');
        if ($url === '' || str_contains($url, 'retrod.in') || str_contains($url, 'retrad.in')) {
            return self::defaultBookingUrl();
        }
        return $url;
    }

    /** @param array<string, mixed> $input */
    public function saveContact(array $input): void
    {
        $errors = [];
        $email = trim((string) ($input['email'] ?? ''));
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors['email'] = 'Enter a valid email address.';
        }

        $phone = $this->digits((string) ($input['phone'] ?? ''));
        if (strlen($phone) < 10 || strlen($phone) > 12) {
            $errors['phone'] = 'Primary phone must be 10–12 digits (without +91).';
        }

        $whatsapp = $this->digits((string) ($input['whatsapp'] ?? ''));
        if (strlen($whatsapp) < 10 || strlen($whatsapp) > 12) {
            $errors['whatsapp'] = 'WhatsApp number must be 10–12 digits (without +91).';
        }

        $address1 = trim(strip_tags((string) ($input['address1'] ?? '')));
        if ($address1 === '' || mb_strlen($address1) > 160) {
            $errors['address1'] = 'Address line 1 is required (max 160 characters).';
        }
        $address2 = mb_substr(trim(strip_tags((string) ($input['address2'] ?? ''))), 0, 160);

        $city = trim(strip_tags((string) ($input['city'] ?? '')));
        $state = trim(strip_tags((string) ($input['state'] ?? '')));
        $country = trim(strip_tags((string) ($input['country'] ?? '')));
        foreach (['city' => $city, 'state' => $state, 'country' => $country] as $k => $v) {
            if ($v === '' || mb_strlen($v) > 80) {
                $errors[$k] = ucfirst($k) . ' is required (max 80 characters).';
            }
        }

        $pincode = $this->digits((string) ($input['pincode'] ?? ''));
        if (strlen($pincode) !== 6) {
            $errors['pincode'] = 'Pincode must be 6 digits.';
        }

        $footerDescription = trim(strip_tags((string) ($input['footerDescription'] ?? '')));
        if (mb_strlen($footerDescription) < 20 || mb_strlen($footerDescription) > 600) {
            $errors['footerDescription'] = 'Footer description must be 20–600 characters.';
        }

        if ($errors !== []) {
            throw new ValidationException($errors);
        }

        $this->repo->update(['contact' => [
            'email' => $email,
            'phone' => $phone,
            'whatsapp' => $whatsapp,
            'address1' => $address1,
            'address2' => $address2,
            'city' => $city,
            'state' => $state,
            'country' => $country,
            'pincode' => $pincode,
            'footerDescription' => $footerDescription,
        ]]);
        Audit::log('settings.contact', 'settings', 'contact');
    }

    /** @param array<string, mixed> $input */
    public function saveBooking(array $input): void
    {
        $errors = [];
        $url = trim((string) ($input['url'] ?? ''));
        if (!filter_var($url, FILTER_VALIDATE_URL) || !str_starts_with(strtolower($url), 'https://')) {
            $errors['url'] = 'Booking URL must be a valid https:// URL.';
        }
        $disclaimer = trim(strip_tags((string) ($input['priceDisclaimer'] ?? '')));
        if ($disclaimer === '' || mb_strlen($disclaimer) > 160) {
            $errors['priceDisclaimer'] = 'Disclaimer is required (max 160 characters).';
        }
        if ($errors !== []) {
            throw new ValidationException($errors);
        }
        $this->repo->update(['booking' => ['url' => $url, 'priceDisclaimer' => $disclaimer]]);
        Audit::log('settings.booking', 'settings', 'booking');
    }

    /** @param array<string, mixed> $contact raw import values, saved without strict validation gaps */
    public function seedContactIfEmpty(array $contact): bool
    {
        $current = $this->repo->get('contact', []);
        if (is_array($current) && !empty($current['email'])) {
            return false;
        }
        $this->repo->update(['contact' => array_merge(self::contactDefaults(), array_filter($contact, static fn($v) => $v !== null && $v !== ''))]);
        Audit::log('settings.contact.seed', 'settings', 'contact');
        return true;
    }

    public function isContactConfigured(): bool
    {
        return (string) ($this->contact()['email'] ?? '') !== '';
    }

    /** @return array<string, string> */
    public static function contactDefaults(): array
    {
        return [
            'email' => '',
            'phone' => '',
            'whatsapp' => '',
            'address1' => '',
            'address2' => '',
            'city' => '',
            'state' => '',
            'country' => '',
            'pincode' => '',
            'footerDescription' => '',
        ];
    }

    private function digits(string $value): string
    {
        $value = preg_replace('/\D+/', '', $value) ?? '';
        if (str_starts_with($value, '91') && strlen($value) === 12) {
            $value = substr($value, 2);
        }
        return $value;
    }
}
