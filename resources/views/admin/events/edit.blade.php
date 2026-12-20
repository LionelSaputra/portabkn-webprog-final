@extends('layout.master')

@section('title', __('app.edit_event_title'))

@section('konten')
<div class="container py-4">
    <div class="row g-4">
        <div class="col-lg-3">
            @include('admin.partials.sidebar')
        </div>

        <div class="col-lg-9">
            <a href="{{ route('admin.events.index') }}" class="text-decoration-none small fw-semibold d-inline-block mb-3">
                <i class="bi bi-arrow-left me-1"></i>{{ __('app.nav_admin_events') }}
            </a>
            <div class="card border rounded-4 shadow-sm p-4">
                <h1 class="h4 fw-bold mb-3 text-dark">{{ __('app.edit_event_title') }}</h1>
                <form action="{{ route('admin.events.update', $event) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    @include('admin.events._form', ['event' => $event])
                    <div class="d-flex justify-content-end gap-2 mt-4">
                        <a href="{{ route('admin.events.index') }}" class="btn btn-outline-secondary">{{ __('app.cancel_btn') }}</a>
                        <button type="submit" class="btn btn-primary fw-semibold">{{ __('app.update_event_btn') }}</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
