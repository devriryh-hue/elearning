<?php
// app/Application/Lesson/Queries/GetLessonQuery.php
namespace App\Application\Lesson\Queries;

use App\Models\Lesson;
use Illuminate\Support\Facades\Cache;

final readonly class AllLessonHandler
{
    public function __invoke(AllLessonQuery $query) {
        $lessons = Cache::remember('lesson_list', 60, function () {
            return Lesson::all();
        });
        return $lessons;
    }
}