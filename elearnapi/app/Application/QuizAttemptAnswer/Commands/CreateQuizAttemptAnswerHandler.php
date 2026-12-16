<?php
// app/Application/Citation/Commands/CreateCitationHandler.php
namespace App\Application\QuizAttemptAnswer\Commands;

use App\Application\QuizAttemptAnswer\Commands\CreateQuizAttemptAnswerCommand;
use App\Models\Quiz_attempt_answer;
use App\Models\Quizze;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Arr;
final class CreateQuizAttemptAnswerHandler
{
    public function __invoke(CreateQuizAttemptAnswerCommand $command)
    {
        $quiz = Quizze::findOrFail($command->quiz_id);
        $attempt = $command->attempt;
       // $request->input('selected_answer')
        $selected_answer= $command->selected_answer;
        $userId= $command->userId;
        abort_unless(
        (int) $attempt->user_id === (int) $userId,
        403,
        "Cette tentative n'appartient pas à l'utilisateur connecté."
    );
    abort_if($attempt->status === 'completed', 409, 'Tentative déjà terminée.');

    
    if (($quiz->type ?? 'single') !== 'single' &&($quiz->type ?? 'single') !== 'multiple_choice') {
    abort(
        422,
        "Cette question est de type '{$quiz->type}' : utilise son endpoint dédié."
    );
}

    abort_unless(
        (int) $quiz->lesson_id === (int) $attempt->lesson_id,
        422,
        "Cette question n'appartient pas à la leçon de la tentative."
    );

    // Toutes les bonnes réponses
    $correctAnswers = collect($quiz->options)
        ->where('correct', true)
        ->pluck('text')
        ->values();

    // Toujours un tableau (Arr::wrap(null) donne un tableau vide)
    $selected = collect(Arr::wrap($selected_answer))->values();

    // Correct si les deux ensembles sont identiques
    $isCorrect = $selected->count() === $correctAnswers->count()
        && $selected->diff($correctAnswers)->isEmpty()
        && $correctAnswers->diff($selected)->isEmpty();

        $answer = Quiz_attempt_answer::updateOrCreate(
                ['quiz_attempt_id' => $attempt->id, 'quiz_id' => $quiz->id],
                [
                    'selected_answer' => json_encode($selected->all(), JSON_UNESCAPED_UNICODE),
                    'is_correct'      => $isCorrect,
                    'points_earned'   => $isCorrect ? (int) $quiz->points : 0,
                    'answered_at'     => now(),
                ]
            );
            $theanswer = $answer->load('quiz_attempt');
            $theanswerrecently = $answer->wasRecentlyCreated;
            $answerglobaly = [
                $theanswer,
                $theanswerrecently? 201 : 200
            ];
        return $answerglobaly;
    }
}