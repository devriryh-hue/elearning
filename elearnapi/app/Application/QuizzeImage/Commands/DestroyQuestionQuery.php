<?php
// app/Application/Lesson/Commands/CreateLessonCommand.php
namespace App\Application\QuizzeImage\Commands;

use App\Models\Quizze;

final readonly class DestroyQuestionQuery
{
    public function __construct(
        public Quizze $quizze
    ) {}
}