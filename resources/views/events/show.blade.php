@extends('layout.master')

@section('title', $event->title)

@section('konten')
@php
    $badgeText = in_array($event->category->badge_color, ['warning', 'info']) ? 'text-dark' : '';
    $percent = $event->quota > 0 ? min(100, (int) round(($event->registrations_count / $event->quota) * 100)) : 100;
@endphp

{{-- Top Header Band --}}
<section class="bg-white border-bottom py-4 mb-4">
    <div class="container">
        <a href="{{ route('events.index') }}" class="text-decoration-none small fw-semibold d-inline-block mb-3">
            <i class="bi bi-arrow-left me-1"></i> {{ __('app.back_to_catalog') }}
        </a>

        <div class="d-flex flex-wrap align-items-center gap-2 mb-2">
            <span class="badge bg-{{ $event->category->badge_color }} {{ $badgeText }}">{{ $event->category->name }}</span>
            <span class="badge {{ $event->isOpen() ? 'bg-success' : 'bg-secondary' }}">
                {{ $event->isOpen() ? __('app.status_open') : __('app.status_completed') }}
            </span>
            <span class="small text-secondary tabular-nums ms-1">
                <i class="bi bi-calendar3 me-1"></i>{{ $event->event_date->format('d M Y, H:i') }} WIB
            </span>
        </div>

        <h1 class="h3 fw-bold mb-1 text-dark">
            {{ $event->title }}
            <i class="bi bi-patch-check-fill text-verified ms-1 fs-5"></i>
        </h1>
        <p class="text-secondary small mb-0">
            <i class="bi bi-geo-alt me-1 text-primary"></i>{{ $event->location }}
        </p>
    </div>
</section>

<div class="container pb-5">
    <div class="row g-4">
        {{-- Kolom Kiri: Poster, Deskripsi & Ruang Webinar Interaktif --}}
        <div class="col-lg-8">
            <div class="card border rounded-4 shadow-sm overflow-hidden mb-4">
                <img src="{{ $event->image_url && ! str_contains($event->image_url, 'picsum.photos') ? $event->image_url : asset($event->defaultImagePath()) }}"
                     class="w-100 object-fit-cover" style="max-height: 340px;" alt="{{ $event->title }}">

                <div class="card-body p-4">
                    <h2 class="h5 fw-bold mb-3">{{ __('app.event_description') }}</h2>
                    <p class="text-secondary mb-0" style="white-space: pre-line;">{{ $event->description }}</p>
                </div>
            </div>

            {{-- Ruang Webinar (YouTube Live + Materi + Live Token O(1) + Livewire Q&A) --}}
            <div class="card border rounded-4 shadow-sm overflow-hidden">
                <div class="card-header bg-white fw-bold py-3 px-4 d-flex justify-content-between align-items-center">
                    <span><i class="bi bi-broadcast text-danger me-2"></i>{{ __('app.webinar_room_title') }}</span>
                    <span class="badge {{ $canAccessRoom ? 'bg-success-subtle text-success-emphasis' : 'bg-secondary-subtle text-secondary-emphasis' }}">
                        {{ $canAccessRoom ? __('app.room_open') : __('app.room_locked') }}
                    </span>
                </div>

                <div class="card-body p-4">
                    @if ($canAccessRoom)
                        @if ($event->youtubeEmbedUrl())
                            <div class="ratio ratio-16x9 rounded-3 overflow-hidden mb-3 border">
                                <iframe src="{{ $event->youtubeEmbedUrl() }}" title="{{ $event->title }}" allowfullscreen></iframe>
                            </div>
                        @endif

                        <div class="d-flex flex-wrap gap-2 mb-4">
                            @if ($event->webinar_url)
                                <a href="{{ $event->webinar_url }}" target="_blank" class="btn btn-outline-danger btn-sm">
                                    <i class="bi bi-play-circle me-1"></i>{{ __('app.open_webinar_btn') }}
                                </a>
                            @endif
                            @if ($event->material_url)
                                <a href="{{ $event->material_url }}" target="_blank" class="btn btn-outline-primary btn-sm">
                                    <i class="bi bi-file-earmark-arrow-down me-1"></i>{{ __('app.download_material_btn') }}
                                </a>
                            @endif
                        </div>

                        {{-- Form Presensi Online Live Token O(1) --}}
                        @if ($registration && Auth::user()->isParticipant())
                            <div class="p-3 rounded-3 border bg-light mb-4">
                                <h3 class="h6 fw-bold mb-1">
                                    <i class="bi bi-key text-primary me-1"></i>{{ __('app.live_token_title') }}
                                </h3>
                                <p class="small text-secondary mb-3">{{ __('app.live_token_desc') }}</p>

                                @if ($registration->attended)
                                    <div class="d-flex flex-wrap align-items-center gap-2">
                                        <span class="badge bg-success">{{ __('app.attended_badge') }}</span>
                                        <span class="small text-secondary">
                                            {{ $registration->attended_at?->format('d M Y, H:i') }} WIB
                                            ({{ $registration->attendance_method === 'online_token' ? __('app.method_online_token') : __('app.method_manual') }})
                                        </span>
                                    </div>
                                @else
                                    <form action="{{ route('events.attend', $event) }}" method="POST" class="row g-2">
                                        @csrf
                                        <div class="col-sm-7">
                                            <input type="text" name="live_token" maxlength="6" value="{{ old('live_token') }}"
                                                   class="form-control font-monospace text-uppercase fw-bold @error('live_token') is-invalid @enderror"
                                                   placeholder="{{ __('app.live_token_placeholder') }}" required>
                                            @error('live_token') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                        </div>
                                        <div class="col-sm-5">
                                            <button type="submit" class="btn btn-primary w-100 fw-semibold">{{ __('app.verify_token_btn') }}</button>
                                        </div>
                                    </form>
                                @endif
                            </div>
                        @endif

                        <livewire:event-qa :event="$event" />
                    @else
                        <div class="text-center text-secondary py-4">
                            <i class="bi bi-lock fs-2 text-primary d-block mb-2"></i>
                            <p class="mb-0">{{ __('app.webinar_locked_hint') }}</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        {{-- Kolom Kanan: Kartu Pendaftaran & Profil Narasumber --}}
        <div class="col-lg-4">
            <div class="sticky-lg-top" style="top: 84px;">
                <div class="card border rounded-4 shadow-sm mb-4">
                    <div class="card-body p-4">
                        <h2 class="h5 fw-bold mb-3">{{ __('app.register_card_title') }}</h2>

                        <ul class="list-unstyled small vstack gap-2 mb-3">
                            <li class="d-flex gap-2">
                                <i class="bi bi-calendar-event text-primary mt-1"></i>
                                <div>
                                    <div class="text-secondary">{{ __('app.schedule_label') }}</div>
                                    <div class="fw-semibold">{{ $event->event_date->format('d M Y, H:i') }} WIB</div>
                                </div>
                            </li>
                            <li class="d-flex gap-2">
                                <i class="bi bi-geo-alt text-primary mt-1"></i>
                                <div>
                                    <div class="text-secondary">{{ __('app.location_label') }}</div>
                                    <div class="fw-semibold">{{ $event->location }}</div>
                                </div>
                            </li>
                            <li class="d-flex gap-2">
                                <i class="bi bi-people text-primary mt-1"></i>
                                <div class="flex-grow-1">
                                    <div class="d-flex justify-content-between">
                                        <span class="text-secondary">{{ __('app.quota_label') }}</span>
                                        <span class="fw-semibold tabular-nums">{{ $percent }}%</span>
                                    </div>
                                    <div class="fw-semibold mb-1">{{ __('app.registered_count', ['count' => $event->registrations_count, 'quota' => $event->quota]) }}</div>
                                    <div class="progress" style="height: 5px;">
                                        <div class="progress-bar {{ $event->remainingQuota() === 0 ? 'bg-danger' : 'bg-primary' }}" style="width: {{ $percent }}%"></div>
                                    </div>
                                </div>
                            </li>
                        </ul>

                        <hr class="my-3">

                        @guest
                            <a href="{{ route('login') }}" class="btn btn-primary w-100 fw-semibold">{{ __('app.login_to_register') }}</a>
                        @elseif (Auth::user()->isParticipant())
                            @if ($registration)
                                <div class="alert alert-success small rounded-3 mb-3">
                                    <div class="fw-bold mb-1"><i class="bi bi-check-circle me-1"></i>{{ __('app.already_registered_badge') }}</div>
                                    NIK: <code class="font-monospace">{{ $registration->maskedNik() }}</code>
                                </div>

                                @if ($registration->attended)
                                    <div class="d-grid gap-2">
                                        <a href="{{ route('events.certificate.pdf', $event) }}" class="btn btn-primary btn-sm fw-semibold">
                                            <i class="bi bi-file-earmark-pdf me-1"></i>{{ __('app.download_pdf_btn') }}
                                        </a>
                                        <a href="{{ route('events.certificate', $event) }}" class="btn btn-outline-secondary btn-sm">
                                            {{ __('app.preview_cert_btn') }}
                                        </a>
                                    </div>
                                @else
                                    <form action="{{ route('events.unregister', $event) }}" method="POST" onsubmit="return confirm('{{ __('app.confirm_cancel') }}')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-outline-danger w-100 btn-sm">{{ __('app.cancel_registration_btn') }}</button>
                                    </form>
                                @endif
                            @elseif (! $event->isOpen())
                                <div class="alert alert-secondary small mb-0">{{ __('app.event_closed_notice') }}</div>
                            @elseif ($event->remainingQuota() === 0)
                                <div class="alert alert-danger small mb-0">{{ __('app.quota_full') }}</div>
                            @else
                                <form action="{{ route('events.register', $event) }}" method="POST">
                                    @csrf
                                    <div class="mb-3">
                                        <label for="nik" class="form-label small fw-semibold">{{ __('app.nik_label') }}</label>
                                        <input type="text" id="nik" name="nik" maxlength="16" value="{{ old('nik', Auth::user()->nik) }}"
                                               class="form-control font-monospace @error('nik') is-invalid @enderror"
                                               placeholder="{{ __('app.nik_placeholder') }}" required>
                                        @error('nik') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                        <div class="form-text"><i class="bi bi-shield-lock me-1"></i>{{ __('app.nik_privacy_note') }}</div>
                                    </div>
                                    <button type="submit" class="btn btn-primary w-100 fw-semibold">{{ __('app.register_event_btn') }}</button>
                                </form>
                            @endif
                        @else
                            <div class="alert alert-info small mb-3">{{ __('app.only_peserta_register') }}</div>
                            @if (Auth::user()->isAdmin())
                                <a href="{{ route('admin.events.participants', $event) }}" class="btn btn-primary w-100 btn-sm fw-semibold">{{ __('app.participants_title') }}</a>
                            @elseif (Auth::id() === $event->speaker_id)
                                <a href="{{ route('speaker.events.participants', $event) }}" class="btn btn-primary w-100 btn-sm fw-semibold">{{ __('app.participants_title') }}</a>
                            @endif
                        @endguest
                    </div>
                </div>

                {{-- Profil Narasumber --}}
                <div class="card border rounded-4 shadow-sm p-4">
                    <div class="small text-secondary mb-2">{{ __('app.speaker_label') }}</div>
                    <div class="d-flex align-items-center gap-3">
                        <div class="bg-primary-subtle text-primary rounded-circle fw-bold d-inline-flex align-items-center justify-content-center flex-shrink-0" style="width: 48px; height: 48px;">
                            {{ strtoupper(substr($event->speaker->name, 0, 1)) }}
                        </div>
                        <div>
                            <div class="fw-bold text-dark">
                                {{ $event->speaker->name }}
                                <i class="bi bi-patch-check-fill text-verified ms-1"></i>
                            </div>
                            @if ($event->speaker->institution)
                                <div class="small text-secondary">{{ $event->speaker->institution }}</div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
