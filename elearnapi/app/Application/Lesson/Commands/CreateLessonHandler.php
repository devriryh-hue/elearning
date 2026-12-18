<?php
// app/Application/Lesson/Commands/CreateLessonHandler.php
namespace App\Application\Lesson\Commands;

use App\Models\Lesson;
use Illuminate\Support\Facades\DB;

final class CreateLessonHandler
{
    public function __invoke(CreateLessonCommand $command)
    {
        $lesson = DB::transaction(function () use ($command) {
            $cit = Lesson::create([
                'title'=>$command->title,
                'description'=>$command->description,
                'video_url'=>$command->video_url,
                'course_id'=>$command->course_id
            ]);
            if ($command->pdfs) {
                $cit->addMedia($command->pdfs)->toMediaCollection('pdfs');
            }
            return $cit;
        });
        return $lesson;
    }
}