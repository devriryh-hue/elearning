<?php
// app/Application/Quizze/Queries/GetQuizzeQuery.php
namespace App\Application\Quizze\Queries;

final readonly class GetQuizzeQuery
{
    public function __construct(public int $QuizzeId) {}
}