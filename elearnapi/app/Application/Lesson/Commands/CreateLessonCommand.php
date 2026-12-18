<?php
// app/Application/Lesson/Commands/CreateLessonCommand.php
namespace App\Application\Lesson\Commands;

use Illuminate\Http\UploadedFile;

final readonly class CreateLessonCommand
{
    public function __construct(
        public string $title,
        public string|null $description,
        public string|null $video_url,
        public int $course_id,
        public ?UploadedFile $pdfs = null,
    ) {}
}