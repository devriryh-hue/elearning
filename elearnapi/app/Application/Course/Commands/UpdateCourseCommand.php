<?php
// app/Application/Course/Commands/CreateCourseCommand.php
namespace App\Application\Course\Commands;

use Illuminate\Http\UploadedFile;
use App\Models\Course;

final readonly class UpdateCourseCommand
{
    public function __construct(
        public Course $course,
        public string $title,
        public string $description,
        public int $teacherId,
        public ?UploadedFile $pdfs = null,
    ) {}
}