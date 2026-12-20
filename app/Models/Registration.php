<?php

namespace App\Models;

use App\Jobs\GenerateCertificatePdfJob;
use Illuminate\Database\Eloquent\Model;

class Registration extends Model
{
    protected $fillable = [
        'user_id', 'event_id', 'nik', 'attended',
        'attendance_method', 'attended_at',
        'certificate_code', 'certificate_status', 'certificate_path',
    ];

    protected function casts(): array
    {
        return [
            'nik' => 'encrypted',
            'attended' => 'boolean',
            'attended_at' => 'datetime',
        ];
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function event()
    {
        return $this->belongsTo(Event::class);
    }

    public function maskedNik(): string
    {
        $plain = (string) $this->nik;

        return strlen($plain) >= 8
            ? substr($plain, 0, 4).'********'.substr($plain, -4)
            : '****';
    }

    // Dipakai bersama oleh presensi Online (Live Token) maupun Manual (Narasumber/Admin)
    public function markAttended(string $method): void
    {
        $code = $this->certificate_code
            ?: 'PBKN-'.now()->format('Y').'-'.str_pad((string) $this->id, 4, '0', STR_PAD_LEFT);

        $this->update([
            'attended' => true,
            'attendance_method' => $method,
            'attended_at' => now(),
            'certificate_code' => $code,
            'certificate_status' => 'processing',
        ]);

        GenerateCertificatePdfJob::dispatch($this->id);
    }

    public function revertAttendance(): void
    {
        $this->update([
            'attended' => false,
            'attendance_method' => null,
            'attended_at' => null,
        ]);
    }
}
