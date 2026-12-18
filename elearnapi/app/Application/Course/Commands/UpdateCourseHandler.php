<?php
// app/Application/Course/Commands/CreateCourseHandler.php
namespace App\Application\Course\Commands;

use App\Models\Course;
use Illuminate\Support\Facades\DB;

final class UpdateCourseHandler
{
    public function __invoke(UpdateCourseCommand $command): Course
    {
        return DB::transaction(function () use ($command) {
            $course = $command->course;
            $course->update([
                'title'       => $command->title,
                'description' => $command->description,
                'teacher_id'  => $command->teacherId,
            ]);

            if ($command->pdfs) {
                $course->addMedia($command->pdfs)->toMediaCollection('pdfs');
            }

            return $course;
        });
    }
}