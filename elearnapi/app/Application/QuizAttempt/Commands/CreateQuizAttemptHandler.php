<?php
// app/Application/Quizze/Commands/CreateQuizzeCommand.php
namespace App\Application\QuizAttempt\Commands;

use App\Models\Quiz_attempt;
final readonly class CreateQuizAttemptHandler
{
    public function __invoke(CreateQuizAttemptCommand $command): int
     {
        $lesson = $command->lesson;
        $attempt = Quiz_attempt::create([
            'user_id' => auth()->id(),
            'lesson_id' => $lesson->id,
            'score' => 0,
            'max_score' => $lesson->quizzes()->sum('points'),
            'status' => 'in_progress',
            'started_at' => now(),
            'course_id'=>$lesson->course_id,
        ]);
        return $attempt;
     }
}