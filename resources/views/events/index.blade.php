@extends('layout.master')

@section('title', __('app.nav_catalog'))

@section('konten')
@php
    $catIcons = ['bi-camera-video', 'bi-megaphone', 'bi-mortarboard', 'bi-tools'];
    $featured = $events->firstWhere('status', 'open') ?? $events->first();
    $featuredRemaining = $featured ? $featured->remainingQuota() : 0;
@endphp

{{-- Split Hero --}}
<section class="bg-white border-bottom py-4 py-lg-5">
    <div class="container">
        <div class="row align-items-center g-4 g-lg-5">
            <div class="col-lg-5">
                <h1 class="fw-bold h2 mb-2 text-dark">{{ __('app.hero_title') }}</h1>
                <p class="text-secondary mb-4">{{ __('app.hero_subtitle') }}</p>

                <div class="bg-light border rounded-4 p-3 mb-3">
                    <form action="{{ route('events.index') }}" method="GET" class="vstack gap-2">
                        <div class="input-group">
                            <span class="input-group-text bg-white border-end-0 text-secondary"><i class="bi bi-search"></i></span>
                            <input type="text" name="search" value="{{ request('search') }}"
                                   class="form-control border-start-0" placeholder="{{ __('app.search_placeholder') }}">
                        </div>

                        <select name="category" class="form-select" aria-label="{{ __('app.all_categories') }}">
                            <option value="">{{ __('app.all_categories') }}</option>
                            @foreach ($categories as $category)
                                <option value="{{ $category->slug }}" @selected(request('category') === $category->slug)>
                                    {{ $category->name }}
                                </option>
                            @endforeach
                        </select>

                        <div class="d-flex gap-2 pt-1">
                            <button type="submit" class="btn btn-primary fw-semibold flex-grow-1">
                                {{ __('app.search_btn') }}
                            </button>
                            @if (request('search') || request('category'))
                                <a href="{{ route('events.index') }}" class="btn btn-outline-secondary">
                                    {{ __('app.reset_filter') }}
                                </a>
                            @endif
                        </div>
                    </form>
                </div>

                <div>
                    <div class="small text-secondary mb-2">{{ __('app.browse_featured_categories') }}</div>
                    <div class="d-flex flex-wrap gap-2 small">
                        @foreach ($categories->take(4) as $category)
                            <a href="{{ route('events.index', ['category' => $category->slug]) }}"
                               class="badge rounded-pill text-decoration-none fw-medium px-3 py-2 {{ request('category') === $category->slug ? 'bg-primary text-white' : 'bg-light text-dark border' }}">
                                {{ $category->name }}
                            </a>
                        @endforeach
                    </div>
                </div>
            </div>

            <div class="col-lg-7">
                <div class="position-relative rounded-4 overflow-hidden shadow-sm">
                    <img src="https://picsum.photos/seed/portabkn-banner/960/560" class="w-100 hero-cover" alt="{{ $featured?->title ?? __('app.hero_title') }}">
                    <div class="card-img-overlay listing-scrim d-flex flex-column justify-content-between p-3 p-md-4 text-white">
                        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2">
                            <span class="badge bg-white text-dark fw-semibold px-3 py-2 shadow-sm">
                                <i class="bi bi-star-fill text-warning me-1"></i>{{ __('app.featured_event_badge') }}
                            </span>
                            <span class="badge bg-dark bg-opacity-75 text-white fw-medium px-3 py-2 tabular-nums">
                                {{ $summary['open_events'] }} {{ __('app.stat_open_events') }}
                            </span>
                        </div>

                        @if ($featured)
                            <div>
                                <div class="d-flex flex-wrap align-items-center gap-2 mb-2">
                                    <span class="badge bg-primary text-white">{{ $featured->category->name }}</span>
                                    <span class="badge bg-white text-dark tabular-nums">
                                        <i class="bi bi-people text-primary me-1"></i>{{ $featuredRemaining > 0 ? __('app.quota_remaining', ['remaining' => $featuredRemaining, 'quota' => $featured->quota]) : __('app.quota_full') }}
                                    </span>
                                </div>
                                <a href="{{ route('events.show', $featured) }}" class="h5 fw-bold text-white text-decoration-none d-block mb-1 stretched-link">
                                    {{ $featured->title }}
                                    <i class="bi bi-patch-check-fill text-verified ms-1"></i>
                                </a>
                                <div class="small text-white opacity-75 tabular-nums">
                                    <i class="bi bi-calendar3 me-1"></i>{{ $featured->event_date->format('d M Y, H:i') }} WIB
                                    <span class="mx-1">&bull;</span>
                                    {{ $featured->location }}
                                </div>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- Category Icon-Tab Bar --}}
<div class="bg-white border-bottom mb-4">
    <div class="container">
        <ul class="nav nav-underline flex-nowrap overflow-auto gap-3 py-1">
            <li class="nav-item">
                <a href="{{ route('events.index', array_filter(['search' => request('search')])) }}"
                   class="nav-link text-nowrap py-2 {{ ! request('category') ? 'active fw-semibold' : 'text-secondary' }}">
                    <i class="bi bi-grid me-1"></i> {{ __('app.all_categories') }}
                </a>
            </li>
            @foreach ($categories as $category)
                <li class="nav-item">
                    <a href="{{ route('events.index', array_filter(['category' => $category->slug, 'search' => request('search')])) }}"
                       class="nav-link text-nowrap py-2 {{ request('category') === $category->slug ? 'active fw-semibold' : 'text-secondary' }}">
                        <i class="bi {{ $catIcons[$loop->index % count($catIcons)] }} me-1"></i> {{ $category->name }}
                    </a>
                </li>
            @endforeach
        </ul>
    </div>
</div>

{{-- Catalog Grid --}}
<div class="container pb-5">
    @if ($events->isEmpty())
        <div class="card border rounded-4 shadow-sm text-center p-5 text-secondary">
            <i class="bi bi-calendar-x fs-2 mb-2 text-primary"></i>
            <p class="mb-0">{{ __('app.no_events_found') }}</p>
        </div>
    @else
        <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-4">
            @foreach ($events as $event)
                @php
                    $remaining = $event->remainingQuota();
                    $percent = $event->quota > 0 ? min(100, (int) round(($event->registrations_count / $event->quota) * 100)) : 100;
                    $badgeText = in_array($event->category->badge_color, ['warning', 'info']) ? 'text-dark' : '';
                @endphp
                <div class="col">
                    <div class="card listing-card border rounded-4 shadow-sm h-100 overflow-hidden">
                        <div class="position-relative">
                            <img src="{{ $event->image_url ?: 'https://picsum.photos/seed/portabkn-'.$event->id.'/800/420' }}"
                                 class="w-100 listing-cover" alt="{{ $event->title }}">

                            <div class="card-img-overlay listing-scrim d-flex flex-column justify-content-between p-3 text-white">
                                <div class="d-flex justify-content-between align-items-start gap-2">
                                    <span class="badge bg-white text-dark fw-semibold shadow-sm px-2 py-1">
                                        <i class="bi bi-calendar3 text-primary me-1"></i>{{ $event->event_date->format('d M Y') }}
                                    </span>
                                    <span class="badge {{ $event->isOpen() ? 'bg-success' : 'bg-secondary' }}">
                                        {{ $event->isOpen() ? __('app.status_open') : __('app.status_completed') }}
                                    </span>
                                </div>

                                <div>
                                    <span class="badge bg-{{ $event->category->badge_color }} {{ $badgeText }} mb-2">{{ $event->category->name }}</span>
                                    <h2 class="h6 fw-bold mb-1">
                                        {{ $event->title }}
                                        <i class="bi bi-patch-check-fill text-verified ms-1"></i>
                                    </h2>
                                    <div class="small text-white opacity-75 text-truncate">
                                        <i class="bi bi-geo-alt me-1"></i>{{ $event->location }}
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="card-body d-flex flex-column">
                            <div class="d-flex justify-content-between align-items-center small text-secondary mb-2">
                                <span class="text-truncate me-2"><i class="bi bi-person-badge me-1 text-primary"></i>{{ $event->speaker->name }}</span>
                                <span class="tabular-nums text-nowrap">{{ $event->event_date->format('H:i') }} WIB</span>
                            </div>

                            <div class="mt-auto pt-2 border-top">
                                <div class="d-flex justify-content-between small mb-1">
                                    <span class="text-secondary">{{ $remaining > 0 ? __('app.quota_remaining', ['remaining' => $remaining, 'quota' => $event->quota]) : __('app.quota_full') }}</span>
                                    <span class="fw-semibold tabular-nums">{{ $percent }}%</span>
                                </div>
                                <div class="progress mb-3" style="height: 5px;">
                                    <div class="progress-bar {{ $remaining === 0 ? 'bg-danger' : 'bg-primary' }}" style="width: {{ $percent }}%"></div>
                                </div>
                                <a href="{{ route('events.show', $event) }}" class="btn btn-outline-primary btn-sm w-100 fw-semibold">
                                    {{ __('app.view_detail') }} <i class="bi bi-arrow-right ms-1"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="d-flex justify-content-center mt-4">
            {{ $events->links() }}
        </div>
    @endif

    {{-- Platform Highlights Band --}}
    <div class="bg-white border rounded-4 p-4 mt-5">
        <div class="row g-4">
            <div class="col-md-4 d-flex gap-3">
                <div class="bg-primary-subtle text-primary rounded-circle d-inline-flex align-items-center justify-content-center flex-shrink-0" style="width: 44px; height: 44px;">
                    <i class="bi bi-shield-lock fs-5"></i>
                </div>
                <div>
                    <h3 class="h6 fw-bold mb-1">{{ __('app.feature_pii_title') }}</h3>
                    <p class="small text-secondary mb-0">{{ __('app.feature_pii_desc') }}</p>
                </div>
            </div>
            <div class="col-md-4 d-flex gap-3">
                <div class="bg-primary-subtle text-primary rounded-circle d-inline-flex align-items-center justify-content-center flex-shrink-0" style="width: 44px; height: 44px;">
                    <i class="bi bi-key fs-5"></i>
                </div>
                <div>
                    <h3 class="h6 fw-bold mb-1">{{ __('app.feature_token_title') }}</h3>
                    <p class="small text-secondary mb-0">{{ __('app.feature_token_desc') }}</p>
                </div>
            </div>
            <div class="col-md-4 d-flex gap-3">
                <div class="bg-primary-subtle text-primary rounded-circle d-inline-flex align-items-center justify-content-center flex-shrink-0" style="width: 44px; height: 44px;">
                    <i class="bi bi-file-earmark-check fs-5"></i>
                </div>
                <div>
                    <h3 class="h6 fw-bold mb-1">{{ __('app.feature_pdf_title') }}</h3>
                    <p class="small text-secondary mb-0">{{ __('app.feature_pdf_desc') }}</p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
