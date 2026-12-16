<?php
// app/Application/Lesson/Commands/CreateLessonCommand.php
namespace App\Application\QuizzeImage\Commands;

use App\Models\Quizze;

final readonly class DestroyOptionQuery
{
    public function __construct(
        public Quizze $quizze,
        public int $mediaId
    ) {}
}