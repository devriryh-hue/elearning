<?php
// app/Application/Lesson/Commands/CreateLessonCommand.php
namespace App\Application\Lesson\Commands;

use Illuminate\Http\UploadedFile;
use App\Models\Lesson;

final readonly class DeleteLessonCommand
{
    public function __construct(
        public Lesson $lesson
    ) {}
}