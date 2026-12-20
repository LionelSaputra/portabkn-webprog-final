<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class Event extends Model
{
    protected $fillable = [
        'category_id',
        'speaker_id',
        'title',
        'description',
        'location',
        'event_date',
        'quota',
        'image_url',
        'webinar_url',
        'material_url',
        'token_secret',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'event_date' => 'datetime',
        ];
    }

    protected static function booted(): void
    {
        static::creating(function (Event $event) {
            if (empty($event->token_secret)) {
                $event->token_secret = Str::random(24);
            }
        });
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function speaker(): BelongsTo
    {
        return $this->belongsTo(User::class, 'speaker_id');
    }

    public function registrations(): HasMany
    {
        return $this->hasMany(Registration::class);
    }

    public function questions(): HasMany
    {
        return $this->hasMany(Question::class);
    }

    public function isOpen(): bool
    {
        return $this->status === 'open';
    }

    public function defaultImagePath(): string
    {
        $bySlug = [
            'webinar' => 'images/event-webinar.jpg',
            'sosialisasi' => 'images/event-sosialisasi.jpg',
            'pelatihan' => 'images/event-pelatihan.jpg',
            'bimbingan-teknis' => 'images/event-bimtek.jpg',
        ];

        $slug = $this->category?->slug;

        if ($slug && isset($bySlug[$slug])) {
            return $bySlug[$slug];
        }

        $fallback = array_values($bySlug);

        return $fallback[(int) $this->id % count($fallback)];
    }

    public function coverImageUrl(): string
    {
        if (! empty($this->image_url) && ! str_contains($this->image_url, 'picsum.photos')) {
            return str_starts_with($this->image_url, 'http://') || str_starts_with($this->image_url, 'https://')
                ? $this->image_url
                : asset($this->image_url);
        }

        return asset($this->defaultImagePath());
    }

    public function remainingQuota(): int
    {
        $used = $this->registrations_count ?? $this->registrations()->count();

        return max(0, $this->quota - $used);
    }

    /**
     * Menghasilkan Live Token 6 karakter yang otomatis berganti tiap 5 menit (kompleksitas O(1)).
     */
    public function currentLiveToken(int $slotOffset = 0): string
    {
        $slot = (int) floor(now()->timestamp / 300) + $slotOffset;
        $hash = hash_hmac('sha256', $this->id.':'.$slot, $this->token_secret);

        return strtoupper(substr($hash, 0, 6));
    }

    public function liveTokenSecondsRemaining(): int
    {
        return 300 - (now()->timestamp % 300);
    }

    /**
     * Validasi Live Token dalam O(1) dengan toleransi 1 siklus sebelumnya (grace window).
     */
    public function verifyLiveToken(string $inputToken): bool
    {
        $normalized = strtoupper(trim($inputToken));

        return hash_equals($this->currentLiveToken(0), $normalized)
            || hash_equals($this->currentLiveToken(-1), $normalized);
    }

    /**
     * Mengubah link YouTube (watch, youtu.be, live, embed) menjadi URL iframe embed yang aman.
     */
    public function youtubeEmbedUrl(): ?string
    {
        if (empty($this->webinar_url)) {
            return null;
        }

        if (preg_match('~(?:youtube\.com/(?:watch\?v=|live/|embed/)|youtu\.be/)([A-Za-z0-9_-]{11})~', $this->webinar_url, $matches)) {
            return 'https://www.youtube.com/embed/'.$matches[1];
        }

        return null;
    }
}
