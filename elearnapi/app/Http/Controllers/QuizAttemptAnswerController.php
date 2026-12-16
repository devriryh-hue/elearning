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
        $answers = $this->queryBus->ask(new DetailsQuizAttemptQuery($attempt));
        return response()->json($answers);
    }
/**
 FIN REFRACTORING
 */
    
}
