<?php

/**
 * SHHIMMERSIP AQUA — Global Helper Functions
 * Auto-loaded in app/Config/Autoload.php ($helpers = ['url', 'form', 'site'])
 */

if (! function_exists('extract_youtube_id')) {
    /**
     * Safely extract the 11-character YouTube video ID from any standard YouTube URL.
     * Supports: watch?v=, youtu.be/, embed/, shorts/
     */
    function extract_youtube_id(?string $url): ?string
    {
        if (empty($url)) {
            return null;
        }
        $url = trim($url);
        if (preg_match('/(?:youtube\.com\/(?:watch\?(?:.*&)?v=|embed\/|shorts\/)|youtu\.be\/)([a-zA-Z0-9_-]{11})/', $url, $matches)) {
            return $matches[1];
        }
        return null;
    }
}

if (! function_exists('youtube_embed_url')) {
    function youtube_embed_url(string $videoId): string
    {
        if (! preg_match('/^[a-zA-Z0-9_-]{11}$/', $videoId)) {
            return '';
        }
        return 'https://www.youtube-nocookie.com/embed/' . $videoId . '?rel=0';
    }
}

if (! function_exists('whatsapp_url')) {
    /**
     * Build a clean https://wa.me/ URL using digits only (with country code, e.g. 918055807523).
     */
    function whatsapp_url(?string $number, string $message = ''): string
    {
        $digits = preg_replace('/\D+/', '', (string) $number);
        if ($digits === '') {
            return '#';
        }
        $url = 'https://wa.me/' . $digits;
        if ($message !== '') {
            $url .= '?text=' . rawurlencode($message);
        }
        return $url;
    }
}

if (! function_exists('slugify')) {
    function slugify(string $text): string
    {
        $text = strtolower(trim($text));
        $text = preg_replace('/[^a-z0-9\s-]/', '', $text);
        $text = preg_replace('/[\s-]+/', '-', $text);
        return trim((string) $text, '-') ?: 'item-' . time();
    }
}

if (! function_exists('safe_unlink_upload')) {
    /**
     * Safely remove an uploaded file strictly inside FCPATH . 'uploads/'.
     */
    function safe_unlink_upload(?string $subDir, ?string $filename): void
    {
        if (empty($filename)) {
            return;
        }
        $cleanName = basename($filename);
        $baseDir   = realpath(FCPATH . 'uploads');
        if ($baseDir === false) {
            return;
        }
        $target = FCPATH . 'uploads/' . trim((string) $subDir, '/') . '/' . $cleanName;
        $real   = realpath($target);
        if ($real !== false && str_starts_with($real, $baseDir . DIRECTORY_SEPARATOR) && is_file($real)) {
            @unlink($real);
        }
    }
}

if (! function_exists('gallery_categories')) {
    /**
     * Canonical image gallery categories shared by frontend & admin.
     *
     * @return array<string, string>
     */
    function gallery_categories(): array
    {
        return [
            'products'      => 'Our Products',
            'manufacturing' => 'Manufacturing',
            'lab'           => 'Quality Lab',
            'events'        => 'Events & Logistics',
            'facility'      => 'Facility',
        ];
    }
}

if (! function_exists('safe_internal_or_http_url')) {
    /**
     * Prevent javascript:/data: injection in admin-entered button/social URLs.
     */
    function safe_internal_or_http_url(?string $url, string $fallback = '#'): string
    {
        $url = trim((string) $url);
        if ($url === '') {
            return $fallback;
        }
        if (preg_match('/^https?:\/\//i', $url)) {
            return $url;
        }
        if (str_starts_with($url, '/') && ! str_starts_with($url, '//')) {
            return base_url(ltrim($url, '/'));
        }
        return $fallback;
    }
}

if (! function_exists('is_active_nav')) {
    function is_active_nav(string $key, string $current): string
    {
        return $key === $current ? ' active' : '';
    }
}

if (! function_exists('upload_image_ratio')) {
    /**
     * Read width/height ratio of an image inside FCPATH . 'uploads/' without loading pixels.
     */
    function upload_image_ratio(string $subDir, ?string $filename): ?float
    {
        if (empty($filename)) {
            return null;
        }
        $path = FCPATH . 'uploads/' . trim($subDir, '/') . '/' . basename($filename);
        if (! is_file($path)) {
            return null;
        }
        $info = @getimagesize($path);
        if (! $info || empty($info[0]) || empty($info[1])) {
            return null;
        }
        return round($info[0] / $info[1], 3);
    }
}

if (! function_exists('gallery_fit_class')) {
    /**
     * Return a fit modifier class so portrait bottles and wide logos are never cropped in 4:3 cards.
     */
    function gallery_fit_class(?string $filename, string $subDir = 'gallery'): string
    {
        $ratio = upload_image_ratio($subDir, $filename);
        if ($ratio === null) {
            return '';
        }
        if ($ratio < 0.95) {
            return ' fit-contain fit-portrait';
        }
        if ($ratio > 2.2) {
            return ' fit-contain fit-wide';
        }
        return '';
    }
}
