<nav class="navbar navbar-expand-lg navbar-light bg-white border-bottom sticky-top py-2">
    <div class="container">
        <a class="navbar-brand fw-bold d-flex align-items-center gap-2 text-dark" href="{{ route('events.index') }}">
            <span class="bg-primary text-white rounded-circle d-inline-flex align-items-center justify-content-center" style="width: 32px; height: 32px;">
                <i class="bi bi-calendar2-check"></i>
            </span>
            <span>Porta<span class="text-primary">BKN</span></span>
        </a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="mainNav">
            <ul class="navbar-nav me-auto gap-lg-2 ms-lg-4">
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('events.index', 'events.show') ? 'active text-primary fw-semibold' : 'text-secondary' }}" href="{{ route('events.index') }}">
                        {{ __('app.nav_catalog') }}
                    </a>
                </li>

                @auth
                    @if (Auth::user()->isParticipant())
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('registrations.*') ? 'active text-primary fw-semibold' : 'text-secondary' }}" href="{{ route('registrations.index') }}">
                                {{ __('app.nav_my_events') }}
                            </a>
                        </li>
                    @elseif (Auth::user()->isSpeaker())
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('speaker.*') ? 'active text-primary fw-semibold' : 'text-secondary' }}" href="{{ route('speaker.dashboard') }}">
                                {{ __('app.nav_speaker_dashboard') }}
                            </a>
                        </li>
                    @elseif (Auth::user()->isAdmin())
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('admin.events.*') ? 'active text-primary fw-semibold' : 'text-secondary' }}" href="{{ route('admin.events.index') }}">
                                {{ __('app.tab_events') }}
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('admin.categories.*') ? 'active text-primary fw-semibold' : 'text-secondary' }}" href="{{ route('admin.categories.index') }}">
                                {{ __('app.tab_categories') }}
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('admin.speakers.*') ? 'active text-primary fw-semibold' : 'text-secondary' }}" href="{{ route('admin.speakers.index') }}">
                                {{ __('app.tab_speakers') }}
                            </a>
                        </li>
                    @endif
                @endauth
            </ul>

            <div class="d-flex align-items-center gap-2 mt-2 mt-lg-0">
                <div class="btn-group btn-group-sm" role="group" aria-label="Language">
                    <a href="{{ route('lang.switch', 'id') }}" class="btn {{ app()->getLocale() === 'id' ? 'btn-primary fw-semibold' : 'btn-outline-secondary' }}">ID</a>
                    <a href="{{ route('lang.switch', 'en') }}" class="btn {{ app()->getLocale() === 'en' ? 'btn-primary fw-semibold' : 'btn-outline-secondary' }}">EN</a>
                </div>

                @guest
                    <a class="btn btn-link btn-sm text-dark text-decoration-none fw-semibold" href="{{ route('login') }}">{{ __('app.login') }}</a>
                    <a class="btn btn-primary btn-sm rounded-pill px-3 fw-semibold" href="{{ route('register') }}">{{ __('app.register') }}</a>
                @else
                    <div class="dropdown">
                        <button class="btn btn-light border rounded-pill btn-sm dropdown-toggle fw-semibold d-flex align-items-center gap-2" type="button" data-bs-toggle="dropdown">
                            <span>{{ Auth::user()->name }}</span>
                            <span class="badge bg-primary-subtle text-primary-emphasis rounded-pill">{{ __('app.role_'.Auth::user()->role) }}</span>
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end shadow-sm border rounded-3">
                            <li class="dropdown-header small text-secondary">{{ Auth::user()->email }}</li>
                            <li><hr class="dropdown-divider my-1"></li>
                            <li>
                                <form action="{{ route('logout') }}" method="POST">
                                    @csrf
                                    <button type="submit" class="dropdown-item text-danger fw-medium">
                                        <i class="bi bi-box-arrow-right me-1"></i> {{ __('app.logout') }}
                                    </button>
                                </form>
                            </li>
                        </ul>
                    </div>
                @endguest
            </div>
        </div>
    </div>
</nav>
