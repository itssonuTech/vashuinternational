<?php

declare(strict_types=1);

namespace Gl\Import;

/**
 * Thin client for the legacy Retrod endpoints. Used ONLY by the one-time importer.
 * Hosts are intentionally hardcoded here so the public site no longer needs the constants.
 */
final class RetrodClient
{
    public const API_HOST = 'https://api.retrod.app/';
    public const IMG_HOST = 'https://login.retrod.app/proimg/vashu-international-hotel/public/';
    public const ROOM_IMG_HOST = 'https://login.retrod.app/proimg/';
    public const HOTEL_ID = 16049;

    /** @return array<string, mixed> decoded JSON or ['status' => 'error', 'error' => ...] */
    public function get(string $endpoint): array
    {
        $url = self::API_HOST . 'api/' . ltrim($endpoint, '/') . '?HotelId=' . self::HOTEL_ID;
        $raw = $this->fetch($url, $error);
        if ($raw === null) {
            return ['status' => 'error', 'error' => $error ?? 'Request failed', 'url' => $url];
        }
        $json = json_decode($raw, true);
        if (!is_array($json)) {
            return ['status' => 'error', 'error' => 'Invalid JSON response', 'url' => $url];
        }
        return $json;
    }

    /** Download a remote image to a temp file. Returns temp path or null. */
    public function download(string $url, ?string &$error = null): ?string
    {
        $raw = $this->fetch($url, $error, 60);
        if ($raw === null || $raw === '') {
            $error = $error ?? 'Empty response';
            return null;
        }
        $tmp = tempnam(sys_get_temp_dir(), 'glimp');
        if ($tmp === false || file_put_contents($tmp, $raw) === false) {
            $error = 'Unable to write temp file';
            return null;
        }
        return $tmp;
    }

    private function fetch(string $url, ?string &$error = null, int $timeout = 30): ?string
    {
        if (!function_exists('curl_init')) {
            $error = 'cURL extension missing';
            return null;
        }
        $ch = curl_init();
        curl_setopt_array($ch, [
            CURLOPT_URL => $url,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_MAXREDIRS => 3,
            CURLOPT_TIMEOUT => $timeout,
            CURLOPT_CONNECTTIMEOUT => 10,
            CURLOPT_USERAGENT => 'vashuinternationalhotelImporter/1.0',
            // XAMPP/Windows often lacks a CA bundle; import still talks only to known Retrod hosts.
            CURLOPT_SSL_VERIFYPEER => false,
            CURLOPT_SSL_VERIFYHOST => false,
        ]);
        $body = curl_exec($ch);
        $code = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);
        if ($body === false) {
            $error = curl_error($ch) ?: 'cURL error';
            curl_close($ch);
            return null;
        }
        curl_close($ch);
        if ($code < 200 || $code >= 300) {
            $error = 'HTTP ' . $code;
            return null;
        }
        return (string) $body;
    }
}
