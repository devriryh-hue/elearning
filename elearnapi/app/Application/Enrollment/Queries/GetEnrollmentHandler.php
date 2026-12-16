<?php
// Queries/GetEnrollmentHandler.php
namespace App\Application\Enrollment\Queries;

use App\Models\Enrollment;

final class GetEnrollmentHandler
{
    public function __invoke(GetEnrollmentQuery $q): Enrollment
    {
        return Enrollment::where('user_id', $q->userId)
            ->where('course_id', $q->courseId)
            ->firstOrFail();
    }
}