<?php
// Queries/GetCoursePercentQuery.php
namespace App\Application\Enrollment\Queries;

final readonly class GetCoursePercentQuery
{
    public function __construct(public int $courseId) {}
}