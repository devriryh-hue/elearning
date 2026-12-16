<?php
// app/Application/Quizze/Queries/GetQuizzeQuery.php
namespace App\Application\Quizze\Queries;

use App\Models\Quizze;

final readonly class QuizQuizzeHandler
{
    public function __invoke(QuizQuizzeQuery $query) {
        $Quizze = $query->Quizze;
        $quizzes = $Quizze->load('quizzes');
        return $quizzes;
    }
}