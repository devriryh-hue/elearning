<?php
// app/Application/Lesson/Commands/CreateLessonHandler.php
namespace App\Application\Lesson\Commands;

use App\Models\Lesson;
use Illuminate\Support\Facades\DB;

final class UpdateLessonHandler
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