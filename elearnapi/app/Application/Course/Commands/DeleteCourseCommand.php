<?php
// app/Application/Course/Commands/CreateCourseCommand.php
namespace App\Application\Course\Commands;

use Illuminate\Http\UploadedFile;
use App\Models\Course;

final readonly class DeleteCourseCommand
{
    public function __construct(
        public Course $course
    ) {}
}