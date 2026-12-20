<div wire:poll.5s>
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3 class="h6 fw-bold mb-0">{{ __('app.qa_title') }} ({{ $questions->count() }})</h3>
        <span class="badge bg-primary-subtle text-primary-emphasis rounded-pill">{{ __('app.qa_realtime_badge') }}</span>
    </div>

    @if ($statusMessage)
        <div class="alert alert-success py-2 small rounded-3">{{ $statusMessage }}</div>
    @endif

    @if ($canAsk)
        <form wire:submit="askQuestion" class="mb-3">
            <div class="input-group">
                <input type="text" wire:model="questionText"
                       class="form-control @error('questionText') is-invalid @enderror"
                       placeholder="{{ __('app.qa_placeholder') }}">
                <button type="submit" class="btn btn-primary fw-semibold">{{ __('app.qa_send_btn') }}</button>
            </div>
            @error('questionText') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
        </form>
    @endif

    @forelse ($questions as $q)
        <div class="p-3 mb-2 rounded-3 border bg-white" wire:key="qa-{{ $q->id }}">
            <div class="d-flex justify-content-between align-items-center small">
                <strong class="text-dark">{{ $q->user->name }}</strong>
                <div class="d-flex align-items-center gap-2">
                    <span class="badge {{ $q->answer ? 'bg-success-subtle text-success-emphasis' : 'bg-warning-subtle text-dark' }}">
                        {{ $q->answer ? __('app.qa_answered') : __('app.qa_waiting') }}
                    </span>
                    @if ($canAnswer)
                        <button type="button" wire:click="deleteQuestion({{ $q->id }})" class="btn btn-link btn-sm text-danger text-decoration-none p-0">
                            {{ __('app.qa_delete') }}
                        </button>
                    @endif
                </div>
            </div>

            <p class="small text-dark mt-2 mb-2">{{ $q->question }}</p>

            @if ($q->answer)
                <div class="p-2 px-3 rounded-3 bg-primary-subtle border border-primary-subtle small text-dark">
                    <strong class="text-primary">{{ __('app.speaker_label') }} / Admin:</strong> {{ $q->answer }}
                </div>
            @elseif ($canAnswer)
                <form wire:submit="answerQuestion({{ $q->id }})" class="input-group input-group-sm mt-2">
                    <input type="text" wire:model="replyTexts.{{ $q->id }}"
                           class="form-control" placeholder="{{ __('app.qa_reply_placeholder') }}">
                    <button type="submit" class="btn btn-outline-primary">{{ __('app.qa_reply_btn') }}</button>
                </form>
            @endif
        </div>
    @empty
        <p class="text-center text-secondary small py-3 mb-0">{{ __('app.qa_empty') }}</p>
    @endforelse
</div>
