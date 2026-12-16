<?php

namespace App\Http\Controllers;
use App\Application\Bus\CommandBus;
use App\Application\Bus\QueryBus;
use App\Application\QuizAttemptAnswer\Commands\CreateQuizAttemptAnswerCommand;
use App\Application\QuizAttemptAnswer\Queries\DetailsQuizAttemptQuery;

use App\Models\Quiz_attempt;
use Illuminate\Http\Request;

class QuizAttemptAnswerController extends Controller
{
public function __construct(
        private CommandBus $commandBus,
        private QueryBus $queryBus,
    ) {}
    /**
     REFRACTORING
     */
public function save(Request $request, Quiz_attempt $attempt)
{
    $request->validate([
        'quiz_id' => 'required|exists:quizzes,id',
    ]);
    $quiz_id = $request->quiz_id;
    $selected_answer=$request->input('selected_answer');
    $userId=(int) $request->user()->id;
/*
    $quiz = Quizze::findOrFail($request->quiz_id);

    abort_unless(
        (int) $attempt->user_id === (int) $request->user()->id,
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
    $selected = collect(Arr::wrap($request->input('selected_answer')))->values();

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

    return response()->json(
        $answer->load('quiz_attempt'),
        $answer->wasRecentlyCreated ? 201 : 200
    );
    */
    $theanswer = $this->commandBus->dispatch(new CreateQuizAttemptAnswerCommand(
            $quiz_id,
            $attempt,
            $selected_answer,
            $userId
    ));
    return response()->json(
        $theanswer[0],
        $theanswer[1],
    );
}
public function details(Quiz_attempt $attempt)
    {
        /*
        $answers['quizz'] = $attempt->load('lesson');
        $answers['answers'] = Quiz_attempt_answer::where('quiz_attempt_id', $attempt->id)->with("quiz")->get();
        */
        $answers = $this->queryBus->ask(new DetailsQuizAttemptQuery($attempt));
        return response()->json($answers);
    }
/**
 FIN REFRACTORING
 */
    
}
