<?php
// app/Application/Lesson/Commands/CreateLessonCommand.php
namespace App\Application\QuizzeImage\Commands;


final readonly class DestroyOptionHandler
{
    public function __invoke(DestroyOptionQuery $command)
    {
        $quizze = $command->quizze;
        $mediaId = $command->mediaId;

        $quizze->media()
            ->where('collection_name', 'option_images')
            ->findOrFail($mediaId)
            ->delete(); 
    }
}