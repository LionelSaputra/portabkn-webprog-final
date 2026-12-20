<div class="card border rounded-4 shadow-sm p-3 bg-white">
    <div class="px-2 pb-2 mb-2 border-bottom small fw-semibold text-secondary">
        <i class="bi bi-grid-1x2 me-2 text-primary"></i>{{ __('app.role_admin') }} Panel
    </div>

    <ul class="nav nav-pills flex-column gap-1">
        <li class="nav-item">
            <a class="nav-link {{ request()->routeIs('admin.events.*') ? 'active text-white fw-semibold' : 'text-dark' }}"
               href="{{ route('admin.events.index') }}">
                <i class="bi bi-calendar2-event me-2"></i>{{ __('app.tab_events') }}
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link {{ request()->routeIs('admin.categories.*') ? 'active text-white fw-semibold' : 'text-dark' }}"
               href="{{ route('admin.categories.index') }}">
                <i class="bi bi-tags me-2"></i>{{ __('app.tab_categories') }}
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link {{ request()->routeIs('admin.speakers.*') ? 'active text-white fw-semibold' : 'text-dark' }}"
               href="{{ route('admin.speakers.index') }}">
                <i class="bi bi-person-video3 me-2"></i>{{ __('app.tab_speakers') }}
            </a>
        </li>
    </ul>
</div>
