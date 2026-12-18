<?php
// app/Application/Lesson/Commands/DestroyPdfHandler.php
namespace App\Application\Course\Commands;


final readonly class DestroyPdfHandler
{
    public function __invoke(DestroyPdfCommand $command)
    {
        $course = $command->course;
        $mediaId = $command->mediaId;

        $course->media()
            ->where('collection_name', 'pdfs')
            ->findOrFail($mediaId)
            ->delete(); 
    }
}