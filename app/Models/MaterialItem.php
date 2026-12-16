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

        if ($this->source_type === 'youtube' || str_contains($url, 'youtube.com') || str_contains($url, 'youtu.be') || str_contains($url, 'youtube-nocookie.com')) {
            return $this->normalizeYoutubeEmbedUrl($url);
        }

        if ($this->source_type === 'drive_file' || str_contains($url, 'drive.google.com/file/d/')) {
            return $this->normalizeDrivePreviewUrl($url);
        }

        return $url;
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

        return str_contains((string) $this->external_url, 'drive.google.com/drive/folders/');
    }

    public function isYoutube(): bool
    {
        if ($this->source_type === 'youtube') {
            return true;
        }

        $url = (string) $this->external_url;

        return str_contains($url, 'youtube.com') || str_contains($url, 'youtu.be') || str_contains($url, 'youtube-nocookie.com');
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
        if (str_contains($url, 'drive.google.com/drive/folders/')) {
            return 'drive_folder';
        }

        if (str_contains($url, 'drive.google.com/file/d/')) {
            return 'drive_file';
        }

        if (str_contains($url, 'youtube.com') || str_contains($url, 'youtu.be') || str_contains($url, 'youtube-nocookie.com')) {
            return 'youtube';
        }

        return 'external';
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
