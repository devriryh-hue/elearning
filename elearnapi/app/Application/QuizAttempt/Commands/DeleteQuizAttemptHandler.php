<?php
// app/Application/Lesson/Commands/CreateLessonHandler.php
namespace App\Application\QuizAttempt\Commands;

use App\Models\Quiz_attempt;
use Illuminate\Support\Facades\DB;

final class DeleteQuizAttemptHandler
{
    public function __invoke(DeleteQuizAttemptCommand $command): void
    {
         DB::transaction(function () use ($command) {
            $Quiz_attempt = $command->Quiz_attempt;
            $Quiz_attempt->delete();
            });
        return ;
    }
}