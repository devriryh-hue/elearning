<?php
// Queries/GetCoursePercentHandler.php
namespace App\Application\Enrollment\Queries;

use App\Models\Course;
use App\Services\Pourcentage as ServicePourcentage;

final class GetCoursePercentHandler
{
    public function __construct(private ServicePourcentage $pourcentage) {}

    public function __invoke(GetCoursePercentQuery $q): int|float
    {
        return $this->pourcentage->pourcentage(Course::findOrFail($q->courseId));
    }
}