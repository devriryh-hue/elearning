<?php
// app/Application/Lesson/Commands/CreateLessonCommand.php
namespace App\Application\Lesson\Commands;

use Illuminate\Http\UploadedFile;
use App\Models\Lesson;

final readonly class UpdateLessonCommand
{
    public function __construct(
        public Lesson $cit,
        public string $title,
        public ?string $description,
        public ?string $video_url,
        public int $course_id,
        public ?UploadedFile $pdfs = null,
    ) {}
}