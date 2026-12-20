<div class="row g-3">
    <div class="col-12">
        <label class="form-label fw-semibold">{{ __('app.field_title') }} *</label>
        <input type="text" name="title" value="{{ old('title', $event->title ?? '') }}"
               class="form-control @error('title') is-invalid @enderror" required>
        @error('title') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-md-6">
        <label class="form-label fw-semibold">{{ __('app.field_category') }} *</label>
        <select name="category_id" class="form-select @error('category_id') is-invalid @enderror" required>
            <option value="">{{ __('app.select_option') }}</option>
            @foreach ($categories as $category)
                <option value="{{ $category->id }}" @selected(old('category_id', $event->category_id ?? '') == $category->id)>
                    {{ $category->name }}
                </option>
            @endforeach
        </select>
        @error('category_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-md-6">
        <label class="form-label fw-semibold">{{ __('app.field_speaker') }} *</label>
        <select name="speaker_id" class="form-select @error('speaker_id') is-invalid @enderror" required>
            <option value="">{{ __('app.select_option') }}</option>
            @foreach ($speakers as $speaker)
                <option value="{{ $speaker->id }}" @selected(old('speaker_id', $event->speaker_id ?? '') == $speaker->id)>
                    {{ $speaker->name }}
                </option>
            @endforeach
        </select>
        @error('speaker_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-md-6">
        <label class="form-label fw-semibold">{{ __('app.field_date') }} *</label>
        <input type="datetime-local" name="event_date"
               value="{{ old('event_date', isset($event) ? $event->event_date->format('Y-m-d\TH:i') : '') }}"
               class="form-control @error('event_date') is-invalid @enderror" required>
        @error('event_date') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-md-6">
        <label class="form-label fw-semibold">{{ __('app.field_location') }} *</label>
        <input type="text" name="location" value="{{ old('location', $event->location ?? '') }}"
               class="form-control @error('location') is-invalid @enderror" required>
        @error('location') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-md-6">
        <label class="form-label fw-semibold">{{ __('app.field_quota') }} *</label>
        <input type="number" name="quota" min="1" value="{{ old('quota', $event->quota ?? 100) }}"
               class="form-control @error('quota') is-invalid @enderror" required>
        @error('quota') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-md-6">
        <label class="form-label fw-semibold">{{ __('app.field_status') }} *</label>
        <select name="status" class="form-select @error('status') is-invalid @enderror" required>
            <option value="open" @selected(old('status', $event->status ?? 'open') === 'open')>{{ __('app.status_open') }}</option>
            <option value="completed" @selected(old('status', $event->status ?? 'open') === 'completed')>{{ __('app.status_completed') }}</option>
        </select>
        @error('status') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-12">
        <label for="image" class="form-label fw-semibold">{{ __('app.field_image_upload') }}</label>
        <input type="file" id="image" name="image" accept="image/jpeg,image/png,image/webp"
               class="form-control @error('image') is-invalid @enderror">
        @error('image') <div class="invalid-feedback">{{ $message }}</div> @enderror
        <div class="form-text">{{ __('app.field_image_hint') }}</div>
        @if (! empty($event?->image_url) && str_starts_with($event->image_url, 'images/uploads/'))
            <div class="mt-2">
                <img src="{{ asset($event->image_url) }}" alt="{{ $event->title }}" class="rounded-3 border" style="height: 80px; width: 140px; object-fit: cover;">
            </div>
        @endif
    </div>

    <div class="col-md-6">
        <label class="form-label fw-semibold">{{ __('app.field_webinar_url') }}</label>
        <input type="url" name="webinar_url" value="{{ old('webinar_url', $event->webinar_url ?? '') }}"
               class="form-control @error('webinar_url') is-invalid @enderror" placeholder="https://www.youtube.com/watch?v=...">
        @error('webinar_url') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-md-6">
        <label class="form-label fw-semibold">{{ __('app.field_material_url') }}</label>
        <input type="url" name="material_url" value="{{ old('material_url', $event->material_url ?? '') }}"
               class="form-control @error('material_url') is-invalid @enderror" placeholder="https://drive.google.com/...">
        @error('material_url') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-12">
        <label class="form-label fw-semibold">{{ __('app.field_description') }} *</label>
        <textarea name="description" rows="4" class="form-control @error('description') is-invalid @enderror" required>{{ old('description', $event->description ?? '') }}</textarea>
        @error('description') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
</div>
