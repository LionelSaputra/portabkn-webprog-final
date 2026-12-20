@extends('layout.master')

@section('title', __('app.admin_categories_title'))

@section('konten')
<div class="container py-4">
    <div class="row g-4">
        <div class="col-lg-3">
            @include('admin.partials.sidebar')
        </div>

        <div class="col-lg-9">
            <h1 class="h3 fw-bold mb-1 text-dark">{{ __('app.admin_categories_title') }}</h1>
            <p class="text-secondary small mb-4">{{ __('app.admin_categories_subtitle') }}</p>

            <div class="row g-4">
                <div class="col-lg-5">
                    <div class="card border rounded-4 shadow-sm p-4">
                        <h2 class="h5 fw-bold mb-3">{{ isset($editingCategory) ? __('app.edit_category_title') : __('app.add_category_title') }}</h2>

                        <form action="{{ isset($editingCategory) ? route('admin.categories.update', $editingCategory) : route('admin.categories.store') }}" method="POST">
                            @csrf
                            @if (isset($editingCategory)) @method('PUT') @endif

                            <div class="mb-3">
                                <label class="form-label fw-semibold small">{{ __('app.category_name_label') }} *</label>
                                <input type="text" name="name" value="{{ old('name', $editingCategory->name ?? '') }}"
                                       class="form-control @error('name') is-invalid @enderror" required>
                                @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>

                            <div class="mb-4">
                                <label class="form-label fw-semibold small">{{ __('app.badge_color_label') }} *</label>
                                <select name="badge_color" class="form-select @error('badge_color') is-invalid @enderror" required>
                                    @foreach (['primary' => 'Biru', 'info' => 'Biru Muda', 'success' => 'Hijau', 'warning' => 'Emas', 'danger' => 'Merah', 'secondary' => 'Abu-abu'] as $val => $label)
                                        <option value="{{ $val }}" @selected(old('badge_color', $editingCategory->badge_color ?? 'primary') === $val)>{{ $label }}</option>
                                    @endforeach
                                </select>
                                @error('badge_color') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>

                            <div class="d-flex gap-2">
                                <button type="submit" class="btn btn-primary fw-semibold flex-grow-1">
                                    {{ isset($editingCategory) ? __('app.update_category_btn') : __('app.save_category_btn') }}
                                </button>
                                @if (isset($editingCategory))
                                    <a href="{{ route('admin.categories.index') }}" class="btn btn-outline-secondary">{{ __('app.cancel_btn') }}</a>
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
                                        <th>{{ __('app.category_name_label') }}</th>
                                        <th>Slug</th>
                                        <th>{{ __('app.col_events_count') }}</th>
                                        <th class="text-end">{{ __('app.col_actions') }}</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse ($categories as $category)
                                        @php
                                            $badgeText = in_array($category->badge_color, ['warning', 'info']) ? 'text-dark' : '';
                                        @endphp
                                        <tr>
                                            <td class="tabular-nums">{{ $loop->iteration }}</td>
                                            <td><span class="badge bg-{{ $category->badge_color }} {{ $badgeText }} px-3 py-2">{{ $category->name }}</span></td>
                                            <td><code class="font-monospace">{{ $category->slug }}</code></td>
                                            <td class="fw-semibold tabular-nums">{{ $category->events_count }}</td>
                                            <td class="text-end">
                                                <div class="d-inline-flex gap-1">
                                                    <a href="{{ route('admin.categories.edit', $category) }}" class="btn btn-outline-secondary btn-sm" title="{{ __('app.edit_btn') }}" aria-label="{{ __('app.edit_btn') }}"><i class="bi bi-pencil"></i></a>
                                                    <form action="{{ route('admin.categories.destroy', $category) }}" method="POST" onsubmit="return confirm('{{ __('app.confirm_delete_category') }}')">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="btn btn-outline-danger btn-sm" title="{{ __('app.delete_btn') }}" aria-label="{{ __('app.delete_btn') }}"><i class="bi bi-trash"></i></button>
                                                    </form>
                                                </div>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr><td colspan="5" class="text-center text-secondary py-4">{{ __('app.no_categories') }}</td></tr>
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
