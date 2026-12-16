<?php
// app/Application/Course/Queries/GetCourseQuery.php
namespace App\Application\Course\Queries;

use App\Models\Course;

final readonly class AllLessonPaginateCourseQuery
{
    public function __construct(
        public ?int $page=1,
        public ?int $per_page=5,
        public Course $course
    ) {}
}