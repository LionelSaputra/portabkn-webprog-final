<?php

namespace App\Jobs;

use App\Models\Registration;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Storage;

class GenerateCertificatePdfJob implements ShouldQueue
{
    use Queueable;

    public function __construct(public int $registrationId) {}

    public function handle(): void
    {
        $registration = Registration::with(['user', 'event.speaker', 'event.category'])
            ->find($this->registrationId);

        if (! $registration || ! $registration->attended || empty($registration->certificate_code)) {
            return;
        }

        $pdf = Pdf::loadView('events.certificate_pdf', [
            'registration' => $registration,
            'event' => $registration->event,
            'user' => $registration->user,
        ])->setPaper('a4', 'landscape');

        $path = 'certificates/'.$registration->certificate_code.'.pdf';
        Storage::disk('local')->put($path, $pdf->output());

        $registration->update([
            'certificate_status' => 'ready',
            'certificate_path' => $path,
        ]);
    }
}
