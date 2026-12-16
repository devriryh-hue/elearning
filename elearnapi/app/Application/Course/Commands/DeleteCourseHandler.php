<?php
// app/Application/Course/Commands/CreateCourseHandler.php
namespace App\Application\Course\Commands;

use App\Models\Course;
use Illuminate\Support\Facades\DB;

final class UpdateCourseHandler
{
    public function __invoke(DeleteCourseCommand $command): void
    {
        return DB::transaction(function () use ($command) {
            $course = $command->course;
            $course->delete();
            return ;
        });
    }
}