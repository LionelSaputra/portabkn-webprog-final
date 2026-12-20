@extends('layout.master')

@section('title', __('app.participants_title'))

@section('konten')
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <a href="{{ $backRoute }}" class="text-decoration-none small fw-semibold"><i class="bi bi-arrow-left me-1"></i>{{ __('app.back_btn') }}</a>
        <a href="{{ route('events.show', $event) }}" class="btn btn-outline-primary btn-sm fw-semibold">{{ __('app.webinar_room_title') }}</a>
    </div>

    {{-- Kotak Live Token Aktif (O(1)) --}}
    <div class="bg-dark text-white rounded-4 p-4 mb-4 shadow-sm">
        <div class="row align-items-center g-3">
            <div class="col-lg-8">
                <h1 class="h4 fw-bold mb-1 text-white">{{ $event->title }}</h1>
                <p class="small text-light opacity-75 mb-0">{{ __('app.active_live_token_desc') }}</p>
            </div>
            <div class="col-lg-4 text-lg-end">
                <div class="small text-light opacity-75 fw-semibold mb-1">
                    <i class="bi bi-key me-1"></i>{{ __('app.active_live_token_title') }}
                </div>
                <div class="fs-3 fw-bold font-monospace bg-white bg-opacity-10 border border-secondary rounded-3 px-4 py-2 d-inline-block" style="letter-spacing: 0.25rem;">
                    {{ $event->currentLiveToken() }}
                </div>
                <div class="small text-light opacity-75 mt-1 tabular-nums" id="tokenTimer">
                    {{ __('app.seconds_remaining', ['seconds' => $event->liveTokenSecondsRemaining()]) }}
                </div>
            </div>
        </div>
    </div>

    {{-- Tabel Peserta --}}
    <div class="card border rounded-4 shadow-sm overflow-hidden">
        <div class="card-header bg-white py-3 px-4 d-flex justify-content-between align-items-center">
            <h2 class="h5 fw-bold mb-0">{{ __('app.participants_title') }}</h2>
            <span class="badge bg-primary-subtle text-primary-emphasis rounded-pill px-3 py-2 tabular-nums">
                {{ $registrations->where('attended', true)->count() }} / {{ $registrations->count() }} {{ __('app.stat_attended') }}
            </span>
        </div>

        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>#</th>
                        <th>{{ __('app.col_participant') }}</th>
                        <th>{{ __('app.col_nik') }}</th>
                        <th>{{ __('app.col_attendance') }}</th>
                        <th>{{ __('app.col_certificate') }}</th>
                        <th class="text-end">{{ __('app.col_actions') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($registrations as $reg)
                        <tr>
                            <td class="tabular-nums">{{ $loop->iteration }}</td>
                            <td>
                                <div class="fw-semibold text-dark">{{ $reg->user->name }}</div>
                                <div class="small text-secondary">{{ $reg->user->institution ?: '-' }} &bull; {{ $reg->user->email }}</div>
                            </td>
                            <td><code class="font-monospace">{{ $reg->maskedNik() }}</code></td>
                            <td>
                                @if ($reg->attended)
                                    <span class="badge bg-success-subtle text-success-emphasis">{{ __('app.attended_badge') }}</span>
                                    <div class="small text-secondary">{{ $reg->attendance_method === 'online_token' ? __('app.method_online_token') : __('app.method_manual') }}</div>
                                @else
                                    <span class="badge bg-secondary-subtle text-secondary-emphasis">{{ __('app.not_attended_badge') }}</span>
                                @endif
                            </td>
                            <td class="small font-monospace">{{ $reg->certificate_code ?: '-' }}</td>
                            <td class="text-end">
                                <form action="{{ route($toggleRouteName, [$event, $reg]) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="btn btn-sm fw-semibold {{ $reg->attended ? 'btn-outline-secondary' : 'btn-success' }}">
                                        {{ $reg->attended ? __('app.revert_attended_btn') : __('app.mark_attended_btn') }}
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="text-center text-secondary py-4">{{ __('app.no_participants') }}</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    let sec = {{ $event->liveTokenSecondsRemaining() }};
    setInterval(() => {
        if (--sec <= 0) return location.reload();
        const el = document.getElementById('tokenTimer');
        if (el) el.textContent = el.textContent.replace(/\d+/, sec);
    }, 1000);
</script>
@endpush
