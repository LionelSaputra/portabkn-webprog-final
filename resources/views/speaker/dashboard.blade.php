@extends('layout.master')

@section('title', __('app.speaker_dashboard_title'))

@section('konten')
<div class="container py-4">
    <h1 class="h3 fw-bold mb-1 text-dark">{{ __('app.speaker_dashboard_title') }}</h1>
    <p class="text-secondary small mb-4">{{ __('app.speaker_dashboard_subtitle') }}</p>

    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <div class="card border rounded-4 shadow-sm p-3 h-100">
                <div class="d-flex justify-content-between align-items-center gap-2">
                    <div>
                        <div class="small text-secondary">{{ __('app.stat_assigned_events') }}</div>
                        <div class="fs-3 fw-bold tabular-nums text-dark">{{ $stats['assigned_events'] }}</div>
                    </div>
                    <span class="bg-primary-subtle text-primary rounded-circle d-inline-flex align-items-center justify-content-center flex-shrink-0" style="width: 42px; height: 42px;">
                        <i class="bi bi-calendar-event fs-5"></i>
                    </span>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card bg-primary text-white border-0 rounded-4 shadow-sm p-3 h-100">
                <div class="d-flex justify-content-between align-items-center gap-2">
                    <div>
                        <div class="small text-white">{{ __('app.stat_total_registrations') }}</div>
                        <div class="fs-3 fw-bold tabular-nums text-white">{{ $stats['total_registrations'] }}</div>
                    </div>
                    <span class="bg-white bg-opacity-25 text-white rounded-circle d-inline-flex align-items-center justify-content-center flex-shrink-0" style="width: 42px; height: 42px;">
                        <i class="bi bi-people fs-5"></i>
                    </span>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border rounded-4 shadow-sm p-3 h-100">
                <div class="d-flex justify-content-between align-items-center gap-2">
                    <div>
                        <div class="small text-secondary">{{ __('app.stat_attended') }}</div>
                        <div class="fs-3 fw-bold tabular-nums text-dark">{{ $stats['total_attended'] }}</div>
                    </div>
                    <span class="bg-success-subtle text-success rounded-circle d-inline-flex align-items-center justify-content-center flex-shrink-0" style="width: 42px; height: 42px;">
                        <i class="bi bi-person-check fs-5"></i>
                    </span>
                </div>
            </div>
        </div>
    </div>

    <div class="card border rounded-4 shadow-sm overflow-hidden">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>{{ __('app.col_title') }}</th>
                        <th>{{ __('app.col_date') }}</th>
                        <th>Live Token</th>
                        <th>{{ __('app.col_quota') }}</th>
                        <th class="text-end">{{ __('app.col_actions') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($events as $event)
                        <tr>
                            <td>
                                <a href="{{ route('events.show', $event) }}" class="fw-semibold text-dark text-decoration-none">{{ $event->title }}</a>
                                <div class="small text-secondary">{{ $event->category->name }} &bull; {{ $event->location }}</div>
                            </td>
                            <td class="small tabular-nums">{{ $event->event_date->format('d M Y, H:i') }}</td>
                            <td><span class="badge bg-dark font-monospace fs-6 px-3 py-2">{{ $event->currentLiveToken() }}</span></td>
                            <td class="small tabular-nums">{{ $event->registrations_count }} / {{ $event->quota }} ({{ $event->attended_count }} {{ __('app.attended_short') }})</td>
                            <td class="text-end">
                                <a href="{{ route('speaker.events.participants', $event) }}" class="btn btn-primary btn-sm fw-semibold">
                                    {{ __('app.participants_btn') }}
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="text-center text-secondary py-4">{{ __('app.no_events_found') }}</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
