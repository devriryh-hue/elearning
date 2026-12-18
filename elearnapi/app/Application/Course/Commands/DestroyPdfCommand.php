<?php
// app/Application/Lesson/Commands/DestroyPdfCommand.php
namespace App\Application\Course\Commands;

use App\Models\Course;

final readonly class DestroyPdfCommand
{
    public function __construct(
        public int $mediaId,
        public Course $course,
    ) {}
}