<?php
// app/Application/Quizze/Queries/GetQuizzeQuery.php
namespace App\Application\Quizze\Queries;

use App\Models\Quizze;

final readonly class QuizzeQuizzeHandler
{
    public function __invoke( QuizzeQuizzeQuery $QuizzeQuizze) {
        $Quizze_id = $QuizzeQuizze->Quizze->id;
        $lesQuizzes = Quizze::where('Quizze_id', $Quizze_id)->get();
        return $lesQuizzes;
    }
}