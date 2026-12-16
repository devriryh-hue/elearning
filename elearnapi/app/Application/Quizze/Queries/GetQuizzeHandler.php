<?php
// app/Application/Quizze/Queries/GetQuizzeHandler.php
namespace App\Application\Quizze\Queries;

use App\Models\Quizze;

final class GetQuizzeHandler
{
    public function __invoke(GetQuizzeQuery $query): Quizze
    {
        return Quizze::findOrFail($query->QuizzeId);
    }
}