<?php
// app/Application/Lesson/Commands/CreateLessonHandler.php
namespace App\Application\QuizAttempt\Commands;

//use App\Models\Lesson;
use Illuminate\Support\Facades\DB;

final class UpdateQuizAttemptHandler
{
    public function __invoke(UpdateQuizAttemptCommand $command): Lesson
    {
        return DB::transaction(function () use ($command) {
            $attempt = $command->attempt;
            $attempt->update([
                'user_id' => auth()->id(),
                'lesson_id' => $attempt->lesson_id,
                'course_id'=>$attempt->course_id,
                'score' => $attempt->calculateScore(),
                'max_score' => $attempt->max_score,
                'status' => 'completed',
                'finished_at' => now(),
            ]);
            $attempts = $attempt->load('lesson');
            return $attempts;
        });
    }
}