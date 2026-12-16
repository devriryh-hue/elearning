<?php

namespace App\Http\Controllers;

use App\Application\Bus\CommandBus;
use App\Application\Quiz\Commands\SubmitAnswerCommand;
use App\Models\Quiz_attempt;
use App\Models\Quizze;
use Illuminate\Http\Request;

class QuizAnswerController extends Controller
{
    public function __construct(private CommandBus $commands) {}

    public function matching(Request $request, Quiz_attempt $attempt, Quizze $quiz)
    {
        $data = $request->validate([
            'pairs'   => ['required', 'array'],
            'pairs.*' => ['string'],
        ]);

        return $this->submit($request, $attempt, $quiz, 'matching', $data['pairs']);
    }

    public function ordering(Request $request, Quiz_attempt $attempt, Quizze $quiz)
    {
        $data = $request->validate([
            'order'   => ['required', 'array'],
            'order.*' => ['string', 'distinct'],
        ]);

        return $this->submit($request, $attempt, $quiz, 'ordering', $data['order']);
    }

    public function typing(Request $request, Quiz_attempt $attempt, Quizze $quiz)
    {
        $data = $request->validate([
            'answer' => ['required', 'string', 'max:500'],
        ]);

        return $this->submit($request, $attempt, $quiz, 'typing', $data['answer']);
    }

    private function submit(Request $request, Quiz_attempt $attempt, Quizze $quiz, string $type, mixed $payload)
    {
        return response()->json($this->commands->dispatch(new SubmitAnswerCommand(
            userId: $request->user()->id,
            attemptId: $attempt->id,
            quizId: $quiz->id,
            type: $type,
            payload: $payload,
        )));
    }
}