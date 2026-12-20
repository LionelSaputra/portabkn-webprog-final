@extends('layout.master')

@section('title', __('app.admin_dashboard_title'))

@section('konten')
<div class="container py-4">
    <div class="row g-4">
        <div class="col-lg-3">
            @include('admin.partials.sidebar')
        </div>

        <div class="col-lg-9">
            <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4">
                <div>
                    <h1 class="h3 fw-bold mb-1 text-dark">{{ __('app.admin_dashboard_title') }}</h1>
                    <p class="text-secondary small mb-0">{{ __('app.admin_dashboard_subtitle') }}</p>
                </div>
                <a href="{{ route('admin.events.create') }}" class="btn btn-primary fw-semibold">
                    <i class="bi bi-plus-lg me-1"></i>{{ __('app.add_event_btn') }}
                </a>
            </div>

            {{-- Statistik Laravel Collection (Sesi 9) --}}
            <div class="row g-3 mb-4">
                <div class="col-6 col-xl-3">
                    <div class="card border rounded-4 shadow-sm p-3 h-100">
                        <div class="d-flex justify-content-between align-items-center gap-2">
                            <div>
                                <div class="small text-secondary">{{ __('app.stat_total_events') }}</div>
                                <div class="fs-3 fw-bold tabular-nums text-dark">{{ $stats['total_events'] }}</div>
                            </div>
                            <span class="bg-primary-subtle text-primary rounded-circle d-inline-flex align-items-center justify-content-center flex-shrink-0" style="width: 42px; height: 42px;">
                                <i class="bi bi-calendar2-event fs-5"></i>
                            </span>
                        </div>
                    </div>
                </div>

                <div class="col-6 col-xl-3">
                    <div class="card bg-primary text-white border-0 rounded-4 shadow-sm p-3 h-100">
                        <div class="d-flex justify-content-between align-items-center gap-2">
                            <div>
                                <div class="small text-white">{{ __('app.stat_open_events') }}</div>
                                <div class="fs-3 fw-bold tabular-nums text-white">{{ $stats['open_events'] }}</div>
                            </div>
                            <span class="bg-white bg-opacity-25 text-white rounded-circle d-inline-flex align-items-center justify-content-center flex-shrink-0" style="width: 42px; height: 42px;">
                                <i class="bi bi-door-open fs-5"></i>
                            </span>
                        </div>
                    </div>
                </div>

                <div class="col-6 col-xl-3">
                    <div class="card border rounded-4 shadow-sm p-3 h-100">
                        <div class="d-flex justify-content-between align-items-center gap-2">
                            <div>
                                <div class="small text-secondary">{{ __('app.stat_total_quota') }}</div>
                                <div class="fs-3 fw-bold tabular-nums text-dark">{{ $stats['total_quota'] }}</div>
                            </div>
                            <span class="bg-info-subtle text-dark rounded-circle d-inline-flex align-items-center justify-content-center flex-shrink-0" style="width: 42px; height: 42px;">
                                <i class="bi bi-ui-checks-grid fs-5"></i>
                            </span>
                        </div>
                    </div>
                </div>

                <div class="col-6 col-xl-3">
                    <div class="card border rounded-4 shadow-sm p-3 h-100">
                        <div class="d-flex justify-content-between align-items-center gap-2">
                            <div>
                                <div class="small text-secondary">{{ __('app.stat_total_registrations') }}</div>
                                <div class="fs-3 fw-bold tabular-nums text-dark">{{ $stats['total_registrations'] }}</div>
                            </div>
                            <span class="bg-success-subtle text-success rounded-circle d-inline-flex align-items-center justify-content-center flex-shrink-0" style="width: 42px; height: 42px;">
                                <i class="bi bi-people fs-5"></i>
                            </span>
                        </div>
                    </div>
                </div>
            </div>

            @if ($categorySummary->isNotEmpty())
                <div class="bg-white border rounded-4 p-3 mb-4 d-flex align-items-center flex-wrap gap-2">
                    <span class="small fw-semibold text-secondary me-1">{{ __('app.category_breakdown') }}:</span>
                    @foreach ($categorySummary as $catName => $catCount)
                        <span class="badge bg-light text-dark border rounded-pill px-3 py-2 fw-medium">
                            {{ $catName }}: <strong class="text-primary tabular-nums">{{ $catCount }}</strong>
                        </span>
                    @endforeach
                </div>
            @endif

            <div class="card border rounded-4 shadow-sm overflow-hidden">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>{{ __('app.col_title') }}</th>
                                <th>{{ __('app.col_category') }}</th>
                                <th>{{ __('app.col_speaker') }}</th>
                                <th>{{ __('app.col_date') }}</th>
                                <th>{{ __('app.col_quota') }}</th>
                                <th class="text-end">{{ __('app.col_actions') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($events as $event)
                                @php
                                    $badgeText = in_array($event->category->badge_color, ['warning', 'info']) ? 'text-dark' : '';
                                @endphp
                                <tr>
                                    <td>
                                        <a href="{{ route('events.show', $event) }}" class="fw-semibold text-dark text-decoration-none">{{ $event->title }}</a>
                                        <div class="small text-secondary">{{ $event->location }}</div>
                                    </td>
                                    <td>
                                        <span class="badge bg-{{ $event->category->badge_color }} {{ $badgeText }}">{{ $event->category->name }}</span>
                                        <span class="badge {{ $event->isOpen() ? 'bg-success-subtle text-success-emphasis' : 'bg-secondary-subtle text-secondary-emphasis' }}">
                                            {{ $event->isOpen() ? __('app.status_open') : __('app.status_completed') }}
                                        </span>
                                    </td>
                                    <td class="small">{{ $event->speaker->name }}</td>
                                    <td class="small tabular-nums">{{ $event->event_date->format('d M Y, H:i') }}</td>
                                    <td class="small fw-semibold tabular-nums">{{ $event->registrations_count }} / {{ $event->quota }}</td>
                                    <td class="text-end">
                                        <div class="d-inline-flex gap-1">
                                            <a href="{{ route('admin.events.participants', $event) }}" class="btn btn-outline-primary btn-sm" title="{{ __('app.participants_btn') }}" aria-label="{{ __('app.participants_btn') }}"><i class="bi bi-people"></i></a>
                                            <a href="{{ route('admin.events.edit', $event) }}" class="btn btn-outline-secondary btn-sm" title="{{ __('app.edit_btn') }}" aria-label="{{ __('app.edit_btn') }}"><i class="bi bi-pencil"></i></a>
                                            <form action="{{ route('admin.events.destroy', $event) }}" method="POST" onsubmit="return confirm('{{ __('app.confirm_delete_event') }}')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-outline-danger btn-sm" title="{{ __('app.delete_btn') }}" aria-label="{{ __('app.delete_btn') }}"><i class="bi bi-trash"></i></button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="6" class="text-center text-secondary py-4">{{ __('app.no_events_found') }}</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="d-flex justify-content-center mt-4">{{ $events->links() }}</div>
        </div>
    </div>
</div>
@endsection
