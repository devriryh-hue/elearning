<?php
// app/Application/Course/Queries/GetCourseQuery.php
namespace App\Application\Course\Queries;

use App\Models\Course;
use Illuminate\Support\Facades\Cache;

final readonly class AllLessonPaginateCourseHandler
{
    public function __invoke(AllLessonPaginateCourseQuery $query) {
        $page = $query->page;
        $cacheKey = $query->cacheKey;
        $perPage = $query->per_page;
        $course = $query->course;
        $coursid = $query->course->id;
        $lessons = Cache::remember(
            "lessons_page_{$page}_perpage_{$perPage}_cours_{$coursid}",
            60,
            fn() => $course->lessons()
                ->latest()
                ->paginate($perPage)
        );
        return $lessons;
    }
}