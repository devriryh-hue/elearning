<?php
// app/Application/Quiz/Commands/ImportQuizzesCommand.php
namespace App\Application\Quiz\Commands;

use App\Application\Quiz\QuizImportFormat;
use Illuminate\Http\UploadedFile;

final readonly class ImportQuizzesCommand
{
    public function __construct(
        public UploadedFile $file,
        public string $lessonTitle,
        public mixed $courseId,          // tel quel : peut valoir null, "null" ou un identifiant
        public ?string $courseTitle,
        public QuizImportFormat $format,
    ) {}
}