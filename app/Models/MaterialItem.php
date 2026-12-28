<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;

class MaterialItem extends Model
{
    use HasFactory;

    protected $fillable = [
        'material_id',
        'label',
        'source_type',
        'file_path',
        'external_url',
        'aspect_ratio',
        'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'sort_order' => 'integer',
        ];
    }

    public function material(): BelongsTo
    {
        return $this->belongsTo(Material::class);
    }

    public function getOpenUrlAttribute(): ?string
    {
        if ($this->source_type === 'upload' && $this->file_path) {
            return Storage::disk('public')->url($this->file_path);
        }

        return $this->external_url;
    }

    public function getEmbedUrlAttribute(): ?string
    {
        if ($this->source_type === 'upload' && $this->file_path) {
            return Storage::disk('public')->url($this->file_path);
        }

        $url = trim((string) $this->external_url);
        if ($url === '') {
            return null;
        }

        if ($this->isDriveFolder()) {
            return null;
        }

        if ($this->source_type === 'youtube' || self::hasHost($url, ['youtube.com', 'youtu.be', 'youtube-nocookie.com'])) {
            return $this->normalizeYoutubeEmbedUrl($url);
        }

        if ($this->source_type === 'drive_file' || (self::hasHost($url, ['drive.google.com']) && str_contains($url, '/file/d/'))) {
            return $this->normalizeDrivePreviewUrl($url);
        }

        // Blokir host di luar whitelist agar URL sembarang tidak dirender dalam iframe publik.
        return self::isAllowedExternalUrl($url) ? $url : null;
    }

    public function isImage(): bool
    {
        if ($this->source_type !== 'upload' || ! $this->file_path) {
            return false;
        }

        $extension = strtolower(pathinfo($this->file_path, PATHINFO_EXTENSION));

        return in_array($extension, ['jpg', 'jpeg', 'png', 'webp', 'gif'], true);
    }

    public function isPdf(): bool
    {
        if ($this->source_type !== 'upload' || ! $this->file_path) {
            return false;
        }

        return strtolower(pathinfo($this->file_path, PATHINFO_EXTENSION)) === 'pdf';
    }

    public function isDriveFolder(): bool
    {
        if ($this->source_type === 'drive_folder') {
            return true;
        }

        $url = (string) $this->external_url;

        return self::hasHost($url, ['drive.google.com']) && str_contains($url, '/drive/folders/');
    }

    public function isYoutube(): bool
    {
        if ($this->source_type === 'youtube') {
            return true;
        }

        return self::hasHost((string) $this->external_url, ['youtube.com', 'youtu.be', 'youtube-nocookie.com']);
    }

    public function isPortrait(): bool
    {
        if ($this->aspect_ratio === 'portrait') {
            return true;
        }

        if ($this->aspect_ratio === 'landscape') {
            return false;
        }

        return str_contains((string) $this->external_url, '/shorts/');
    }

    /**
     * Deteksi otomatis tipe sumber dari URL eksternal yang dimasukkan petugas.
     */
    public static function detectExternalSourceType(string $url): string
    {
        if (self::hasHost($url, ['drive.google.com']) && str_contains($url, '/drive/folders/')) {
            return 'drive_folder';
        }

        if (self::hasHost($url, ['drive.google.com']) && str_contains($url, '/file/d/')) {
            return 'drive_file';
        }

        if (self::hasHost($url, ['youtube.com', 'youtu.be', 'youtube-nocookie.com'])) {
            return 'youtube';
        }

        return 'external';
    }

    /**
     * Cek apakah tautan berasal dari domain YouTube yang diizinkan.
     */
    public static function isYoutubeUrl(string $url): bool
    {
        return self::hasHost($url, ['youtube.com', 'youtu.be', 'youtube-nocookie.com']);
    }

    /**
     * Cek apakah tautan berasal dari domain Google Drive yang diizinkan.
     */
    public static function isDriveUrl(string $url): bool
    {
        return self::hasHost($url, ['drive.google.com']);
    }

    /**
     * Izinkan hanya tautan Google Drive dan YouTube untuk mencegah embed host sembarang.
     */
    public static function isAllowedExternalUrl(string $url): bool
    {
        return self::isDriveUrl($url) || self::isYoutubeUrl($url);
    }

    /**
     * Pastikan pencocokan host tidak tertipu oleh query string atau path.
     *
     * @param  array<int, string>  $domains
     */
    protected static function hasHost(string $url, array $domains): bool
    {
        $host = strtolower((string) parse_url($url, PHP_URL_HOST));
        if ($host === '') {
            return false;
        }

        foreach ($domains as $domain) {
            if ($host === $domain || str_ends_with($host, '.'.$domain)) {
                return true;
            }
        }

        return false;
    }

    protected function normalizeDrivePreviewUrl(string $url): string
    {
        if (preg_match('#/file/d/([a-zA-Z0-9_-]+)#', $url, $matches)) {
            return 'https://drive.google.com/file/d/'.$matches[1].'/preview';
        }

        return $url;
    }

    protected function normalizeYoutubeEmbedUrl(string $url): string
    {
        if (preg_match('#(?:youtube\.com/watch\?v=|youtu\.be/|youtube\.com/embed/|youtube-nocookie\.com/embed/|youtube\.com/shorts/)([a-zA-Z0-9_-]{6,})#', $url, $matches)) {
            return 'https://www.youtube-nocookie.com/embed/'.$matches[1].'?rel=0';
        }

        return $url;
    }
}
