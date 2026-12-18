<?php
// app/Application/Lesson/Commands/DestroyPdfHandler.php
namespace App\Application\Lesson\Commands;


final readonly class DestroyPdfHandler
{
    public function __invoke(DestroyPdfCommand $command)
    {
        $lesson = $command->lesson;
        $mediaId = $command->mediaId;

        $lesson->media()
            ->where('collection_name', 'pdfs')
            ->findOrFail($mediaId)
            ->delete(); 
    }
}