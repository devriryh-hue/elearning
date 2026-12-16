<?php
// app/Application/Lesson/Queries/GetLessonQuery.php
namespace App\Application\Lesson\Queries;

use App\Models\Lesson;

final readonly class ShowLessonQuery
{
    public function __construct(
        public Lesson $lesson
    ) {
         
    }
}