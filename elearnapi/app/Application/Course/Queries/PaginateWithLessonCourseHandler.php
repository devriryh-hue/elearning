<?php
// app/Application/Course/Queries/GetCourseQuery.php
namespace App\Application\Course\Queries;

use App\Models\Course;
use Illuminate\Support\Facades\Cache;

final readonly class PaginateWithLessonCourseHandler
{
    public function __invoke(PaginateWithLessonCourseQuery $query) {
        $search = $query->search;
        $cacheKey = $query->cacheKey;
        $perPage = $query->per_page;
        
        $courses = Cache::remember($cacheKey, 05, function () use ($search, $perPage) {

            //$query = Course::with('teacher', 'lessons')->latest();
            $query = Course::with('teacher', 'lessons')
                ->whereDoesntHave('quiz_attempt')
                ->orWhereHas('quiz_attempt', fn($quiz) => $quiz->where('status', 'in_progress'))
                ->latest();
            if (!empty($search)) {
                $query->where('title', 'like', "%{$search}%");
            }

            return $query->paginate($perPage);
        });
        return $courses;
    }
}