@extends('layout.master')

@section('title', __('app.login'))

@section('konten')
<div class="container py-4 py-lg-5">
    <div class="row justify-content-center">
        <div class="col-lg-10 col-xl-9">
            <div class="card border rounded-4 shadow-sm overflow-hidden">
                <div class="row g-0">
                    <div class="col-md-5 d-none d-md-block position-relative">
                        <img src="https://picsum.photos/seed/portabkn-office/720/900"
                             class="w-100 h-100 object-fit-cover" alt="PortaBKN">
                        <div class="card-img-overlay listing-scrim d-flex flex-column justify-content-end p-4 text-white">
                            <h2 class="h5 fw-bold mb-2">{{ __('app.auth_panel_title') }}</h2>
                            <p class="small text-white opacity-75 mb-0">{{ __('app.auth_panel_desc') }}</p>
                        </div>
                    </div>

                    <div class="col-md-7 p-4 p-lg-5">
                        <div class="text-center mb-4">
                            <span class="bg-primary text-white rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 44px; height: 44px;">
                                <i class="bi bi-calendar2-check fs-5"></i>
                            </span>
                            <h1 class="h4 fw-bold mb-1 text-dark">{{ __('app.login_heading') }}</h1>
                            <p class="small text-secondary mb-0">
                                {{ __('app.no_account') }}
                                <a href="{{ route('register') }}" class="fw-semibold text-decoration-none">{{ __('app.register') }}</a>
                            </p>
                        </div>

                        <form method="POST" action="{{ route('login') }}">
                            @csrf
                            <div class="mb-3">
                                <label for="email" class="form-label fw-semibold small">{{ __('app.email_label') }}</label>
                                <input type="email" id="email" name="email" value="{{ old('email') }}"
                                       class="form-control @error('email') is-invalid @enderror" required autofocus>
                                @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>

                            <div class="mb-3">
                                <label for="password" class="form-label fw-semibold small">{{ __('app.password_label') }}</label>
                                <input type="password" id="password" name="password"
                                       class="form-control @error('password') is-invalid @enderror" required>
                                @error('password') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>

                            <div class="form-check mb-4">
                                <input class="form-check-input" type="checkbox" name="remember" id="remember" @checked(old('remember'))>
                                <label class="form-check-label small text-secondary" for="remember">{{ __('app.remember_me') }}</label>
                            </div>

                            <button type="submit" class="btn btn-primary w-100 py-2 fw-semibold">{{ __('app.login') }}</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
