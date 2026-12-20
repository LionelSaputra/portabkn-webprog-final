@extends('layout.master')

@section('title', __('app.my_events_title'))

@section('konten')
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4">
        <div>
            <h1 class="h3 fw-bold mb-1 text-dark">{{ __('app.my_events_title') }}</h1>
            <p class="text-secondary mb-0">{{ __('app.my_events_subtitle') }}</p>
        </div>
        <a href="{{ route('events.index') }}" class="btn btn-outline-primary btn-sm fw-semibold">
            <i class="bi bi-compass me-1"></i>{{ __('app.browse_catalog') }}
        </a>
    </div>

    @if ($registrations->isEmpty())
        <div class="card border rounded-4 shadow-sm text-center p-5">
            <i class="bi bi-calendar2-plus fs-2 text-primary mb-2"></i>
            <p class="text-secondary mb-3">{{ __('app.no_registrations') }}</p>
            <div><a href="{{ route('events.index') }}" class="btn btn-primary fw-semibold">{{ __('app.browse_catalog') }}</a></div>
        </div>
    @else
        <div class="row row-cols-1 row-cols-md-2 g-4">
            @foreach ($registrations as $reg)
                @php
                    $badgeText = in_array($reg->event->category->badge_color, ['warning', 'info']) ? 'text-dark' : '';
                @endphp
                <div class="col">
                    <div class="card border rounded-4 shadow-sm h-100">
                        <div class="card-body p-4 d-flex flex-column">
                            <div class="d-flex justify-content-between align-items-center gap-2 mb-2">
                                <span class="badge bg-{{ $reg->event->category->badge_color }} {{ $badgeText }}">{{ $reg->event->category->name }}</span>
                                <span class="badge {{ $reg->attended ? 'bg-success-subtle text-success-emphasis' : 'bg-warning-subtle text-dark' }}">
                                    {{ $reg->attended ? __('app.attended_badge') : __('app.not_attended_badge') }}
                                </span>
                            </div>

                            <h2 class="h5 fw-bold mb-2 text-dark">{{ $reg->event->title }}</h2>
                            <p class="small text-secondary mb-1">
                                <i class="bi bi-calendar3 text-primary me-1"></i>{{ $reg->event->event_date->format('d M Y, H:i') }} WIB
                                <span class="mx-1">&bull;</span>
                                {{ $reg->event->speaker->name }}
                            </p>
                            <p class="small text-secondary mb-3">
                                NIK: <code class="font-monospace">{{ $reg->maskedNik() }}</code>
                                @if ($reg->attended)
                                    <span class="mx-1">&bull;</span>
                                    <span class="font-monospace fw-semibold text-dark">{{ $reg->certificate_code }}</span>
                                    ({{ $reg->certificate_status === 'ready' ? __('app.certificate_ready') : __('app.certificate_processing') }})
                                @endif
                            </p>

                            <div class="mt-auto pt-3 border-top d-flex flex-wrap gap-2">
                                <a href="{{ route('events.show', $reg->event) }}" class="btn btn-outline-primary btn-sm fw-semibold">{{ __('app.view_detail') }}</a>
                                @if ($reg->attended)
                                    <a href="{{ route('events.certificate.pdf', $reg->event) }}" class="btn btn-primary btn-sm fw-semibold">
                                        <i class="bi bi-file-earmark-pdf me-1"></i>{{ __('app.download_pdf_btn') }}
                                    </a>
                                    <a href="{{ route('events.certificate', $reg->event) }}" class="btn btn-outline-secondary btn-sm">{{ __('app.preview_cert_btn') }}</a>
                                @else
                                    <form action="{{ route('events.unregister', $reg->event) }}" method="POST" onsubmit="return confirm('{{ __('app.confirm_cancel') }}')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-outline-danger btn-sm">{{ __('app.cancel_registration_btn') }}</button>
                                    </form>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="d-flex justify-content-center mt-4">{{ $registrations->links() }}</div>
    @endif
</div>
@endsection
