<?php
// app/Application/Lesson/Queries/GetLessonHandler.php
namespace App\Application\Lesson\Queries;

use App\Models\Lesson;

final class GetLessonHandler
{
    public function __invoke(GetLessonQuery $query): Lesson
    {
        return Lesson::findOrFail($query->lessonId);
    }
}