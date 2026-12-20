<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <title>{{ __('app.cert_heading') }} - {{ $registration->certificate_code }}</title>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;600;700&family=JetBrains+Mono:wght@500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="{{ asset('css/portabkn.css') }}" rel="stylesheet">
</head>
<body class="py-4">
<div class="container">
    <div class="d-flex justify-content-between mb-4 no-print">
        <a href="{{ route('registrations.index') }}" class="btn btn-outline-secondary btn-sm">{{ __('app.nav_my_events') }}</a>
        <div class="d-flex gap-2">
            <a href="{{ route('events.certificate.pdf', $event) }}" class="btn btn-primary btn-sm fw-semibold">{{ __('app.download_pdf_btn') }}</a>
            <button type="button" onclick="window.print()" class="btn btn-dark btn-sm fw-semibold">{{ __('app.print_pdf_btn') }}</button>
        </div>
    </div>

    <div class="cert-sheet p-5 mx-auto text-center shadow-sm">
        <div class="small fw-bold text-uppercase mb-2 text-dark" style="letter-spacing: 2px;">PORTABKN &bull; {{ __('app.brand_tagline') }}</div>
        <h1 class="fw-bold mb-1 text-dark">{{ __('app.cert_heading') }}</h1>
        <p class="small text-secondary mb-4">{{ __('app.cert_number') }}: <strong class="font-monospace">{{ $registration->certificate_code }}</strong></p>

        <p class="text-secondary mb-1">{{ __('app.cert_subheading') }}</p>
        <h2 class="fw-bold text-primary mb-1">{{ $user->name }}</h2>
        <p class="text-secondary mb-4">{{ $user->institution ?: 'Peserta Umum' }} &bull; NIK: <span class="font-monospace">{{ $registration->maskedNik() }}</span></p>

        <p class="text-secondary mb-1">{{ __('app.cert_has_participated') }}</p>
        <h3 class="h4 fw-bold mb-2 text-dark">{{ $event->title }}</h3>
        <p class="small text-secondary mb-5">{{ $event->category->name }} &bull; {{ $event->event_date->format('d F Y') }}</p>

        <div class="row justify-content-around pt-3">
            <div class="col-5">
                <div class="border-top border-2 pt-2 fw-bold text-dark">{{ $event->speaker->name }}</div>
                <div class="small text-secondary">{{ __('app.speaker_label') }}</div>
            </div>
            <div class="col-5">
                <div class="border-top border-2 pt-2 fw-bold text-dark">Panitia PortaBKN</div>
                <div class="small text-secondary">Administrator</div>
            </div>
        </div>
    </div>
</div>
</body>
</html>
