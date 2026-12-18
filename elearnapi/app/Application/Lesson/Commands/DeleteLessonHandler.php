<?php
// app/Application/Lesson/Commands/DeleteLessonHandler.php
namespace App\Application\Lesson\Commands;

use Illuminate\Support\Facades\DB;

final class DeleteLessonHandler
{
    public function __invoke(DeleteLessonCommand $command): void
    {
         DB::transaction(function () use ($command) {
            $lesson = $command->lesson;
            $lesson->delete();
            });
        return ;
    }
}