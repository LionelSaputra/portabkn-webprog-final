@extends('layout.master')

@section('title', __('app.admin_speakers_title'))

@section('konten')
<div class="container py-4">
    <div class="row g-4">
        <div class="col-lg-3">
            @include('admin.partials.sidebar')
        </div>

        <div class="col-lg-9">
            <h1 class="h3 fw-bold mb-1 text-dark">{{ __('app.admin_speakers_title') }}</h1>
            <p class="text-secondary small mb-4">{{ __('app.admin_speakers_subtitle') }}</p>

            <div class="row g-4">
                <div class="col-lg-5">
                    <div class="card border rounded-4 shadow-sm p-4">
                        <h2 class="h5 fw-bold mb-3">{{ isset($editingSpeaker) ? __('app.edit_speaker_title') : __('app.add_speaker_title') }}</h2>

                        <form action="{{ isset($editingSpeaker) ? route('admin.speakers.update', $editingSpeaker) : route('admin.speakers.store') }}" method="POST">
                            @csrf
                            @if (isset($editingSpeaker)) @method('PUT') @endif

                            <div class="mb-3">
                                <label class="form-label fw-semibold small">{{ __('app.name_label') }} *</label>
                                <input type="text" name="name" value="{{ old('name', $editingSpeaker->name ?? '') }}"
                                       class="form-control @error('name') is-invalid @enderror" required>
                                @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-semibold small">{{ __('app.email_label') }} *</label>
                                <input type="email" name="email" value="{{ old('email', $editingSpeaker->email ?? '') }}"
                                       class="form-control @error('email') is-invalid @enderror" required>
                                @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-semibold small">{{ __('app.institution_label') }}</label>
                                <input type="text" name="institution" value="{{ old('institution', $editingSpeaker->institution ?? '') }}"
                                       class="form-control @error('institution') is-invalid @enderror">
                                @error('institution') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>

                            <div class="mb-4">
                                <label class="form-label fw-semibold small">{{ __('app.password_label') }} {{ isset($editingSpeaker) ? '' : '*' }}</label>
                                <input type="password" name="password" class="form-control @error('password') is-invalid @enderror" @required(! isset($editingSpeaker))>
                                @error('password') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                @if (isset($editingSpeaker))
                                    <div class="form-text">{{ __('app.password_optional_hint') }}</div>
                                @endif
                            </div>

                            <div class="d-flex gap-2">
                                <button type="submit" class="btn btn-primary fw-semibold flex-grow-1">
                                    {{ isset($editingSpeaker) ? __('app.update_speaker_btn') : __('app.save_speaker_btn') }}
                                </button>
                                @if (isset($editingSpeaker))
                                    <a href="{{ route('admin.speakers.index') }}" class="btn btn-outline-secondary">{{ __('app.cancel_btn') }}</a>
                                @endif
                            </div>
                        </form>
                    </div>
                </div>

                <div class="col-lg-7">
                    <div class="card border rounded-4 shadow-sm overflow-hidden">
                        <div class="table-responsive">
                            <table class="table table-hover align-middle mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th>#</th>
                                        <th>{{ __('app.col_speaker') }}</th>
                                        <th>{{ __('app.col_institution') }}</th>
                                        <th>{{ __('app.col_events_count') }}</th>
                                        <th class="text-end">{{ __('app.col_actions') }}</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse ($speakers as $speaker)
                                        <tr>
                                            <td class="tabular-nums">{{ $loop->iteration }}</td>
                                            <td>
                                                <div class="fw-semibold text-dark">{{ $speaker->name }}</div>
                                                <div class="small text-secondary">{{ $speaker->email }}</div>
                                            </td>
                                            <td class="small">{{ $speaker->institution ?: '-' }}</td>
                                            <td class="fw-semibold tabular-nums">{{ $speaker->speaking_events_count }}</td>
                                            <td class="text-end">
                                                <div class="d-inline-flex gap-1">
                                                    <a href="{{ route('admin.speakers.edit', $speaker) }}" class="btn btn-outline-secondary btn-sm" title="{{ __('app.edit_btn') }}" aria-label="{{ __('app.edit_btn') }}"><i class="bi bi-pencil"></i></a>
                                                    <form action="{{ route('admin.speakers.destroy', $speaker) }}" method="POST" onsubmit="return confirm('{{ __('app.confirm_delete_speaker') }}')">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="btn btn-outline-danger btn-sm" title="{{ __('app.delete_btn') }}" aria-label="{{ __('app.delete_btn') }}"><i class="bi bi-trash"></i></button>
                                                    </form>
                                                </div>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr><td colspan="5" class="text-center text-secondary py-4">{{ __('app.no_speakers') }}</td></tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
