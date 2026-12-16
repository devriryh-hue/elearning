<?php
// app/Application/Lesson/Commands/CreateLessonCommand.php
namespace App\Application\QuizzeImage\Commands;


final readonly class DestroyQuestionHandler
{
    public function __invoke(DestroyQuestionQuery $command)
    {
        $quizze = $command->quizze;
        
        $quizze->clearMediaCollection('question_image');

    }
}