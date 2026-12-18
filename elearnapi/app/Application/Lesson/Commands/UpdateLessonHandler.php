<?php
// app/Application/Lesson/Commands/CreateLessonHandler.php
namespace App\Application\Lesson\Commands;

use App\Models\Lesson;
use Illuminate\Support\Facades\DB;

final class UpdateLessonHandler
{
    public function __invoke(UpdateLessonCommand $command): Lesson
    {
        return DB::transaction(function () use ($command) {
            $lesson = $command->cit;
            $lesson->update([
                'title'=>$command->title,
                'description'=>$command->description,
                'video_url'=>$command->video_url,
                'course_id'=>$command->course_id
            ]);
            if ($command->pdfs) {
                $lesson->addMedia($command->pdfs)->toMediaCollection('pdfs');
            }
            return $lesson;
        });
    }
}