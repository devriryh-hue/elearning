<?php
// app/Application/Lesson/Queries/GetLessonQuery.php
namespace App\Application\Lesson\Queries;

use App\Models\Lesson;

final readonly class QuizLessonHandler
{
    public function __invoke(QuizLessonQuery $query) {
        $lesson = $query->lesson;
        $quizzes = $lesson->load('quizzes');
        return $quizzes;
    }
}