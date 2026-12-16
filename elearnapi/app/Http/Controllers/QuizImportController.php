<?php

namespace App\Http\Controllers;

use App\Application\Bus\CommandBus;
use App\Application\Quiz\Commands\ImportQuizzesCommand;
use App\Application\Quiz\QuizImportFormat;
use App\Http\Requests\QuizImportRequest;

class QuizImportController extends Controller
{
    public function __construct(private CommandBus $commands) {}

    public function uploadJson(QuizImportRequest $request)
    {
        $course = $this->import($request, QuizImportFormat::Choices);

        return response()->json([
            'success' => true,
            'message' => 'Fichier JSON téléchargé avec succès',
            'course'  => $course,
        ]);
    }

    public function uploadJsonFormatBD(QuizImportRequest $request)
    {
        $this->import($request, QuizImportFormat::Options);

        return response()->json([
            'success' => true,
            'message' => 'Fichier JSON téléchargé avec succès',
        ]);
    }

    private function import(QuizImportRequest $request, QuizImportFormat $format): mixed
    {
        return $this->commands->dispatch(new ImportQuizzesCommand(
            file: $request->file('json_file'),
            lessonTitle: $request->validated('lesson_title'),
            courseId: $request->validated('course_id'),
            courseTitle: $request->validated('cours_title'),
            format: $format,
        ));
    }
}