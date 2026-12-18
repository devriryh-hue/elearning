<?php

namespace App\Http\Controllers;

use App\Application\Bus\CommandBus;
use App\Application\Bus\QueryBus;
use App\Application\Course\Commands\CreateCourseCommand;
use App\Application\Course\Commands\DeleteCourseCommand;
use App\Application\Course\Commands\DestroyPdfCommand;
use App\Application\Course\Commands\UpdateCourseCommand;
use App\Application\Course\Queries\AllCourseQuery;
use App\Application\Course\Queries\AllLessonPaginateCourseQuery;
use App\Application\Course\Queries\GetCourseQuery;
use App\Application\Course\Queries\PaginateCourseQuery;
use App\Application\Course\Queries\PaginateWithLessonCourseQuery;
use App\Application\Course\Queries\ShowCourseQuery;
use App\Http\Requests\StoreCourseRequest;
use App\Http\Requests\UpdateCourseRequest;
use App\Jobs\RecalculateCourseProgress;
use App\Models\Course;
use App\Models\Lesson;
use App\Models\Quiz_attempt;
use App\Models\Quizze;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use League\Tactician\Handler\MethodNameInflector\MethodNameInflector;

class CourseController extends Controller
{
    public function __construct(
        private CommandBus $commandBus,
        private QueryBus $queryBus,
    ) {}
    
     public function getAllCourses()
    {
        $course = $this->queryBus->ask(new AllCourseQuery());

        return response()->json($course);
    }
    
    
    
    /**
     * Store a newly created resource in storage. ARCHITECTURE CQRS
     */
    

    public function store(StoreCourseRequest $request)
    {
        $courseId = $this->commandBus->dispatch(new CreateCourseCommand(
            $request->validated('title'),
             $request->validated('description'),
            (int) $request->validated('teacher_id'),
            $request->file('pdfs'),
        ));

        $course = $this->queryBus->ask(new GetCourseQuery($courseId));

        return response()->json($course, 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(Course $course)
    {
        //
        $courses = $this->queryBus->ask(new ShowCourseQuery($course));
        return $courses;
        //return $courses->load('teacher');
    }

    public function update(UpdateCourseRequest $request, Course $course)
    {
        $course = $this->commandBus->dispatch(new UpdateCourseCommand(
            $course,
            $request->validated('title'),
            $request->validated('description'),
            (int) $request->validated('teacher_id'),
            $request->file('pdfs'),
        ));

        return response()->json($course);
    }
    /**
     * Remove the specified resource from storage.
     */
    
    public function destroy(Course $course)
    {
        $this->commandBus->dispatch(new DeleteCourseCommand(
            $course
        ));
        return response()->json([
            'message' => 'Cours supprimé'
        ]);
    }
    public function index(Request $request)
    {
        $page = $request->input('page', 1);
        $perPage = $request->input('per_page', 5);
        $search = $request->input('search', '');

        $cacheKey = "courses_page_{$page}_perpage_{$perPage}_search_" . md5($search);
$courses = $this->queryBus->ask(new PaginateCourseQuery($perPage, $search, $cacheKey));
        
        
        return response()->json($courses);
    }
    public function avecLessons()
    {

        $page = request('page', 1);
        $perPage = request('per_page', 6);
        $search = request('search', '');

        $cacheKey = "courseswithlessons_page_{$page}_perpage_{$perPage}_search_" . md5($search);
$courses = $this->queryBus->ask(new PaginateWithLessonCourseQuery($perPage, $search, $cacheKey));
  
        return response()->json($courses);
    }
    public function showAllLessons(Course $course)
    {
        //
        $page = request('page', 1);

        $perPage = request('per_page', 5);
        
        $lessons = $this->queryBus->ask(new AllLessonPaginateCourseQuery($page, $perPage, $course));
 
        return response()->json($lessons);
    }
    public function destroyPdf(Course $course, int $mediaId)
    {
        $this->commandBus->dispatch(new DestroyPdfCommand(
            $mediaId,
            $course,
        ));
        return response()->json([
            'message' => 'PDF supprimé'
        ]);
    }
/**A REFRACTORISER EN CQRS */
    
        
    
    

}
