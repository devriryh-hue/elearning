<?php

namespace App\Http\Controllers;

use App\Application\Bus\CommandBus;
use App\Application\Bus\QueryBus;
use App\Application\Lesson\Commands\CreateLessonCommand;
use App\Application\Lesson\Commands\DeleteLessonCommand;
use App\Application\Lesson\Commands\DestroyPdfCommand;
use App\Application\Lesson\Commands\UpdateLessonCommand;
use App\Application\Lesson\Queries\AllLessonQuery;
use App\Application\Lesson\Queries\GetLessonQuery;
use App\Application\Lesson\Queries\PaginateLessonQuery;
use App\Application\Lesson\Queries\QuizLessonQuery;
use App\Application\Lesson\Queries\ShowLessonQuery;
use App\Http\Requests\StoreLessonRequest;
use App\Http\Requests\UpdateLessonRequest;
use App\Models\Lesson;
use App\Models\Quizze;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

class LessonController extends Controller
{
    public function __construct(
        private CommandBus $commandBus,
        private QueryBus $queryBus,
    ) {}
    public function getAllLessons()
    {
        $lessons = $this->queryBus->ask(new AllLessonQuery());

        return response()->json($lessons);
    }
    /**
     * Display a listing of the resource.
     REFRACTORING
     */

    public function index(Request $request)
    {
        $page = $request->input('page', 1);
        $perPage = $request->input('per_page', 5);
        $perPage =  (int) $perPage > 0 ? (int) $perPage : 5; // Ensure perPage is a positive integer
        $search = $request->input('search', '');
        $courseId = $request->input('course_id', '');

        $cacheKey = "lessons_page_{$page}_perpage_{$perPage}_search_" . md5($search) . "_course_" . md5($courseId);

        $lessons = $this->queryBus->ask(new PaginateLessonQuery($perPage, $search, $cacheKey, $courseId));


        return response()->json($lessons);
    }
    
    /**
     * Store a newly created resource in storage.
     */
    
    public function store(StoreLessonRequest $request)
    {
        $lessonId = $this->commandBus->dispatch(new CreateLessonCommand(
            $request->validated('title'),
            $request->validated('description'),
            $request->validated('video_url'),
            $request->validated('course_id'),
            $request->file('pdfs'),
        ));

        //$lesson = $this->queryBus->ask(new GetLessonQuery($lessonId));

        return response()->json($lessonId, 201);
    }
    public function show(Lesson $lesson)
    {
        //
        $lesson = $this->queryBus->ask(new ShowLessonQuery($lesson));
        return $lesson;
        //return $courses->load('teacher');
    }
    public function update(UpdateLessonRequest $request, Lesson $lesson)
    {
        $citation = $this->commandBus->dispatch(new UpdateLessonCommand(
            $lesson,
            $request->validated('title'),
            $request->validated('description'),
            $request->validated('video_url'),
            $request->validated('course_id'),
            $request->file('pdfs'),
        ));

        return response()->json($citation);
    }
    public function destroy(Lesson $lesson)
    {
        //
        $this->commandBus->dispatch(new DeleteLessonCommand(
            $lesson
        ));
        return response()->json([
            'message' => 'Lesson supprimé'
        ]);
    }
    public function destroyPdf(Lesson $lesson, int $mediaId)
    {
        $this->commandBus->dispatch(new DestroyPdfCommand(
            $mediaId,
            $lesson,
        ));
        return response()->json([
            'message' => 'PDF supprimé'
        ]);
    }
    public function showAllQuizzes(Lesson $lesson)
    {
        
        $quizzes = $this->queryBus->ask(new QuizLessonQuery($lesson));
        return response()->json($quizzes);
    }
    /**
    FIN REFRACTORING
     */
    
    /**
     * Remove the specified resource from storage.
     */
    
    
}
