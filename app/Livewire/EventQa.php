<?php

namespace App\Livewire;

use App\Models\Event;
use App\Models\Question;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class EventQa extends Component
{
    public Event $event;

    public string $questionText = '';

    public array $replyTexts = [];

    public ?string $statusMessage = null;

    public function canAsk(): bool
    {
        $user = Auth::user();

        return $user
            && $user->isParticipant()
            && $this->event->registrations()->where('user_id', $user->id)->exists();
    }

    public function canAnswer(): bool
    {
        $user = Auth::user();

        return $user && ($user->isAdmin() || $user->id === $this->event->speaker_id);
    }

    public function askQuestion(): void
    {
        if (! $this->canAsk()) {
            return;
        }

        $this->validate(['questionText' => ['required', 'string', 'min:5', 'max:500']]);

        Question::create([
            'event_id' => $this->event->id,
            'user_id' => Auth::id(),
            'question' => trim($this->questionText),
        ]);

        $this->questionText = '';
        $this->statusMessage = __('app.qa_submitted');
    }

    public function answerQuestion(int $questionId): void
    {
        if (! $this->canAnswer()) {
            return;
        }

        $this->validate(["replyTexts.{$questionId}" => ['required', 'string', 'min:2', 'max:1000']]);

        Question::where('id', $questionId)
            ->where('event_id', $this->event->id)
            ->update([
                'answer' => trim($this->replyTexts[$questionId]),
                'answered_at' => now(),
            ]);

        unset($this->replyTexts[$questionId]);
        $this->statusMessage = __('app.qa_answered_msg');
    }

    public function deleteQuestion(int $questionId): void
    {
        if ($this->canAnswer()) {
            Question::where('id', $questionId)->where('event_id', $this->event->id)->delete();
        }
    }

    public function render()
    {
        return view('livewire.event-qa', [
            'questions' => $this->event->questions()->with('user')->latest()->get(),
            'canAsk' => $this->canAsk(),
            'canAnswer' => $this->canAnswer(),
        ]);
    }
}
