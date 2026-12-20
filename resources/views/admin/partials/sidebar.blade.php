<div class="bg-dark text-white rounded-4 p-3 shadow-sm">
    <div class="px-2 pb-2 mb-2 border-bottom border-secondary small fw-semibold text-light">
        <i class="bi bi-grid-1x2 me-2 text-primary"></i>{{ __('app.role_admin') }} Panel
    </div>

    <ul class="nav nav-pills flex-column gap-1">
        <li class="nav-item">
            <a class="nav-link {{ request()->routeIs('admin.events.index', 'admin.events.edit', 'admin.events.participants') ? 'active text-white fw-semibold' : 'text-light opacity-75' }}"
               href="{{ route('admin.events.index') }}">
                <i class="bi bi-calendar2-event me-2"></i>{{ __('app.tab_events') }}
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link {{ request()->routeIs('admin.events.create') ? 'active text-white fw-semibold' : 'text-light opacity-75' }}"
               href="{{ route('admin.events.create') }}">
                <i class="bi bi-plus-circle me-2"></i>{{ __('app.add_event_btn') }}
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link {{ request()->routeIs('admin.categories.*') ? 'active text-white fw-semibold' : 'text-light opacity-75' }}"
               href="{{ route('admin.categories.index') }}">
                <i class="bi bi-tags me-2"></i>{{ __('app.tab_categories') }}
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link {{ request()->routeIs('admin.speakers.*') ? 'active text-white fw-semibold' : 'text-light opacity-75' }}"
               href="{{ route('admin.speakers.index') }}">
                <i class="bi bi-person-video3 me-2"></i>{{ __('app.tab_speakers') }}
            </a>
        </li>
    </ul>

    <hr class="border-secondary my-3">

    <ul class="nav nav-pills flex-column">
        <li class="nav-item">
            <a class="nav-link text-light opacity-75" href="{{ route('events.index') }}">
                <i class="bi bi-box-arrow-up-right me-2"></i>{{ __('app.nav_catalog') }}
            </a>
        </li>
    </ul>
</div>
