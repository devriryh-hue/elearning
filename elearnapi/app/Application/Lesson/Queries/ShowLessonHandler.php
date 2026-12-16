<?php
// app/Application/Lesson/Queries/GetLessonQuery.php
namespace App\Application\Lesson\Queries;

use App\Models\Lesson;
use Illuminate\Support\Facades\Cache;

final readonly class ShowLessonHandler
{
    public function __invoke(ShowLessonQuery $query) {
        $lesson = $query->lesson;
        //return $lesson->load('lesson');
        return $lesson->load('course');
    }
}