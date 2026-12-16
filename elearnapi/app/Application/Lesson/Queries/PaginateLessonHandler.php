<?php
// app/Application/Lesson/Queries/GetLessonQuery.php
namespace App\Application\Lesson\Queries;

use App\Models\Lesson;
use Illuminate\Support\Facades\Cache;

final readonly class PaginateLessonHandler
{
    public function __invoke(PaginateLessonQuery $query) {
        $search = $query->search;
        $cacheKey = $query->cacheKey;
        $perPage = $query->per_page;
        $courseId = $query->courseId;
        $lessons = Cache::remember($cacheKey, 05, function () use ($search, $perPage, $courseId) {

            $query = Lesson::with('course')->latest();

            if (!empty($search)) {
                $query->where('title', 'like', "%{$search}%");
            }

            if (!empty($courseId)) {
                $query->where('course_id', $courseId);
            }

            return $query->paginate($perPage);
        });
        return $lessons;
    }
}