<?php
// app/Application/Quizze/Commands/CreateQuizzeCommand.php
namespace App\Application\QuizAttempt\Commands;

use Illuminate\Http\UploadedFile;
use App\Models\Lesson;
final readonly class CreateQuizAttemptCommand
{
    public function __construct(
        public Lesson $lesson,
    ) {}
}