<?php
// app/Application/Lesson/Commands/CreateLessonCommand.php
namespace App\Application\QuizAttempt\Commands;

//use Illuminate\Http\UploadedFile;
use App\Models\Quiz_attempt;

final readonly class UpdateQuizAttemptCommand
{
    public function __construct(
        public Quiz_attempt $attempt,
    ) {}
}