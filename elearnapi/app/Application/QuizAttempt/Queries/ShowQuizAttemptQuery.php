<?php
// app/Application/Quizze/Queries/GetQuizzeQuery.php
namespace App\Application\QuizAttempt\Queries;

use App\Models\Quiz_attempt;

final readonly class ShowQuizAttemptQuery
{
    public function __construct(
        public Quiz_attempt $quiz_attempt
    ) {
         
    }
}