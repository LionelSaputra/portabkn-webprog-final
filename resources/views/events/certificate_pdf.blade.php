<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Sertifikat {{ $registration->certificate_code }}</title>
    <style>
        @page { margin: 24px; }
        body { font-family: DejaVu Sans, sans-serif; color: #1d2636; text-align: center; }
        .frame { border: 6px solid #1d2636; padding: 10px; }
        .inner { border: 2px solid #d97706; padding: 32px 40px; }
        h1 { color: #1d2636; font-size: 28px; margin: 6px 0; }
        .name { color: #1d6ce0; font-size: 26px; font-weight: bold; margin: 8px 0 4px; }
        .event { color: #1d2636; font-size: 18px; font-weight: bold; margin: 8px 0; }
        .muted { color: #526074; font-size: 12px; }
        table { width: 100%; margin-top: 40px; border-collapse: collapse; }
        td { width: 50%; padding: 0 36px; text-align: center; }
        .sig { border-top: 1px solid #1d2636; padding-top: 6px; font-weight: bold; font-size: 13px; color: #1d2636; }
    </style>
</head>
<body>
<div class="frame">
    <div class="inner">
        <div class="muted" style="letter-spacing:2px; font-weight:bold;">PORTABKN &bull; PORTAL KEGIATAN KEPEGAWAIAN</div>
        <h1>SERTIFIKAT KEIKUTSERTAAN</h1>
        <p class="muted">Nomor Sertifikat: <strong>{{ $registration->certificate_code }}</strong></p>

        <p class="muted" style="margin-top:20px;">Diberikan kepada:</p>
        <div class="name">{{ $user->name }}</div>
        <p class="muted">{{ $user->institution ?: 'Peserta Umum' }} &bull; NIK: {{ $registration->maskedNik() }}</p>

        <p class="muted" style="margin-top:18px;">Atas partisipasi aktif sebagai Peserta dalam kegiatan:</p>
        <div class="event">{{ $event->title }}</div>
        <p class="muted">{{ $event->category->name }} &bull; {{ $event->event_date->format('d F Y') }} &bull; {{ $event->location }}</p>

        <table>
            <tr>
                <td><div class="sig">{{ $event->speaker->name }}</div><div class="muted">Narasumber</div></td>
                <td><div class="sig">Panitia PortaBKN</div><div class="muted">Administrator Kegiatan</div></td>
            </tr>
        </table>
    </div>
</div>
</body>
</html>
