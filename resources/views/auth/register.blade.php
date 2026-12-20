@extends('layout.master')

@section('title', __('app.register'))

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
                                <i class="bi bi-person-plus fs-5"></i>
                            </span>
                            <h1 class="h4 fw-bold mb-1 text-dark">{{ __('app.register_heading') }}</h1>
                            <p class="small text-secondary mb-0">
                                {{ __('app.have_account') }}
                                <a href="{{ route('login') }}" class="fw-semibold text-decoration-none">{{ __('app.login') }}</a>
                            </p>
                        </div>

                        <form method="POST" action="{{ route('register') }}">
                            @csrf
                            <div class="mb-3">
                                <label for="name" class="form-label fw-semibold small">{{ __('app.name_label') }} *</label>
                                <input type="text" id="name" name="name" value="{{ old('name') }}"
                                       class="form-control @error('name') is-invalid @enderror" required autofocus>
                                @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>

                            <div class="mb-3">
                                <label for="email" class="form-label fw-semibold small">{{ __('app.email_label') }} *</label>
                                <input type="email" id="email" name="email" value="{{ old('email') }}"
                                       class="form-control @error('email') is-invalid @enderror" required>
                                @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>

                            <div class="row g-3 mb-3">
                                <div class="col-md-6">
                                    <label for="institution" class="form-label fw-semibold small">{{ __('app.institution_label') }}</label>
                                    <input type="text" id="institution" name="institution" value="{{ old('institution') }}"
                                           class="form-control @error('institution') is-invalid @enderror">
                                    @error('institution') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                </div>
                                <div class="col-md-6">
                                    <label for="nik" class="form-label fw-semibold small">{{ __('app.nik_label') }}</label>
                                    <input type="text" id="nik" name="nik" maxlength="16" value="{{ old('nik') }}"
                                           class="form-control font-monospace @error('nik') is-invalid @enderror" placeholder="{{ __('app.nik_placeholder') }}">
                                    @error('nik') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                </div>
                            </div>

                            <div class="row g-3 mb-3">
                                <div class="col-md-6">
                                    <label for="password" class="form-label fw-semibold small">{{ __('app.password_label') }} *</label>
                                    <input type="password" id="password" name="password" class="form-control @error('password') is-invalid @enderror" required>
                                    @error('password') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                </div>
                                <div class="col-md-6">
                                    <label for="password_confirmation" class="form-label fw-semibold small">{{ __('app.password_confirm_label') }} *</label>
                                    <input type="password" id="password_confirmation" name="password_confirmation" class="form-control" required>
                                </div>
                            </div>

                            <p class="small text-secondary mb-3">
                                <i class="bi bi-shield-lock me-1 text-primary"></i>{{ __('app.nik_privacy_note') }}
                            </p>

                            <button type="submit" class="btn btn-primary w-100 py-2 fw-semibold">{{ __('app.register') }}</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
