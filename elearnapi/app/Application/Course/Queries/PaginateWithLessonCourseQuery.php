<?php
// app/Application/Course/Queries/GetCourseQuery.php
namespace App\Application\Course\Queries;

use App\Models\Course;

final readonly class PaginateWithLessonCourseQuery
{
    public function __construct(
        public int $per_page=5,
        public ?string $search='',
        public string $cacheKey='',
    ) {}
}