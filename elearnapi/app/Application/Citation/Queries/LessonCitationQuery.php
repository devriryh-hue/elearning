<?php
// app/Application/Citation/Queries/GetCitationQuery.php
namespace App\Application\Citation\Queries;

use App\Models\Lesson;

final readonly class LessonCitationQuery
{
    public function __construct(public Lesson $lesson) {}
}