<?php
// app/Application/Course/Queries/GetCourseQuery.php
namespace App\Application\Course\Queries;

use App\Models\Course;
use Illuminate\Support\Facades\Cache;

final readonly class AllCourseHandler
{
    public function __invoke(AllCourseQuery $query) {
        $courses = Cache::remember('course_list', 60, function () {
            return Course::all();
        });
        return $courses;
    }
}