<?php
// app/Application/Lesson/Commands/DestroyPdfCommand.php
namespace App\Application\Lesson\Commands;

use App\Models\Lesson;

final readonly class DestroyPdfCommand
{
    public function __construct(
        public int $mediaId,
        public Lesson $lesson,
    ) {}
}