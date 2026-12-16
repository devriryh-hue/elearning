<?php
// app/Application/Course/Queries/GetCourseQuery.php
namespace App\Application\Course\Queries;

use App\Models\Course;

final readonly class ShowCourseQuery
{
    public function __construct(
        public Course $course
    ) {
         
    }
}