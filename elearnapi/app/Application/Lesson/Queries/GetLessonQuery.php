<?php
// app/Application/Lesson/Queries/GetLessonQuery.php
namespace App\Application\Lesson\Queries;

final readonly class GetLessonQuery
{
    public function __construct(public int $lessonId) {}
}