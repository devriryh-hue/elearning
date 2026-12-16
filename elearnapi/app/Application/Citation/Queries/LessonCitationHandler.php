<?php
// app/Application/Citation/Queries/GetCitationQuery.php
namespace App\Application\Citation\Queries;

use App\Models\Citation;

final readonly class LessonCitationHandler
{
    public function __invoke( LessonCitationQuery $lessonCitation) {
        $lesson_id = $lessonCitation->lesson->id;
        $lescitations = Citation::where('lesson_id', $lesson_id)->get();
        return $lescitations;
    }
}