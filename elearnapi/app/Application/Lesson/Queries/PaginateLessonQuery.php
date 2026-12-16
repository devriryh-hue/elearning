<?php
// app/Application/Lesson/Queries/GetLessonQuery.php
namespace App\Application\Lesson\Queries;

use App\Models\Lesson;

final readonly class PaginateLessonQuery
{
    public function __construct(
        public int $per_page=5,
        public ?string $search='',
        public string $cacheKey='',
        public ?string $courseId
    ) {}
}