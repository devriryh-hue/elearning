<?php
// app/Application/Quiz/Commands/ImportQuizzesHandler.php
namespace App\Application\Quiz\Commands;

use App\Services\QuizImportService;
use Illuminate\Support\Facades\DB;

final class ImportQuizzesHandler
{
    public function __construct(private QuizImportService $service) {}

    public function __invoke(ImportQuizzesCommand $c): mixed
    {
        // Tout ou rien : si une question échoue, on n'obtient pas un cours à moitié importé
        return DB::transaction(fn () => $this->service->import(
            $c->file,
            [
                'json_file'    => $c->file,       // présent dans l'appel actuel : on reste identique
                'lesson_title' => $c->lessonTitle,
                'course_id'    => $c->courseId,
                'cours_title'  => $c->courseTitle,
            ],
            $c->format->value,
        ));
    }
}