<?php
// app/Application/Course/Queries/GetCourseQuery.php
namespace App\Application\Course\Queries;

use App\Models\Course;
use Illuminate\Support\Facades\Cache;

final readonly class ShowCourseHandler
{
    public function __invoke(ShowCourseQuery $query) {
        $course = $query->course;
        return $course->load('teacher');
    }
}