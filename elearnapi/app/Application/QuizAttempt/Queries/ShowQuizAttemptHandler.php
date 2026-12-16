<?php
// app/Application/Quizze/Queries/GetQuizzeQuery.php
namespace App\Application\QuizAttempt\Queries;

use App\Models\Quiz_attempt;
use Illuminate\Support\Facades\Cache;

final readonly class ShowQuizAttemptHandler
{
    public function __invoke(ShowQuizAttemptQuery $query) {
        $quizAttempt = $query->quiz_attempt;
        return $quizAttempt->load('lesson', 'course');
    }
}