<?php
// app/Application/Lesson/Commands/CreateLessonCommand.php
namespace App\Application\QuizAttempt\Commands;

use App\Models\Quiz_attempt;

final readonly class DeleteQuizAttemptCommand
{
    public function __construct(
        public Quiz_attempt $Quiz_attempt
    ) {}
}