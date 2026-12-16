<?php
// app/Application/Citation/Commands/CreateCitationCommand.php
namespace App\Application\QuizAttemptAnswer\Queries;

use Illuminate\Http\UploadedFile;
use App\Models\Quiz_attempt_answer;
use Illuminate\Support\Facades\DB;
final readonly class DetailsQuizAttemptHandler{
 public function __invoke(DetailsQuizAttemptQuery $command)
    {
        $attempt = $command->attempt;
        //return $attempt;
        $answers['quizz'] = $attempt->load('lesson');
        $answers['answers'] = Quiz_attempt_answer::where('quiz_attempt_id', $attempt->id)->with("quiz")->get();
        return $answers;
    }
}