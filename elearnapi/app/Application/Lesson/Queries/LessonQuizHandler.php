<?php
// app/Application/Lesson/Queries/GetLessonQuery.php
namespace App\Application\Lesson\Queries;

use App\Models\Lesson;

final readonly class LessonLessonHandler
{
    public function __invoke( LessonLessonQuery $lessonLesson) {
        $lesson_id = $lessonLesson->lesson->id;
        $lesLessons = Lesson::where('lesson_id', $lesson_id)->get();
        return $lesLessons;
    }
}