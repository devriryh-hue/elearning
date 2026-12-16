<?php
// Commands/SyncEnrollmentProgressHandler.php
namespace App\Application\Enrollment\Commands;

use App\Models\Course;
use App\Models\Enrollment;
use App\Services\Pourcentage as ServicePourcentage;

final class SyncEnrollmentProgressHandler
{
    public function __construct(private ServicePourcentage $pourcentage) {}

    public function __invoke(SyncEnrollmentProgressCommand $c): void
    {
        $course  = Course::findOrFail($c->courseId);
        $percent = $this->pourcentage->pourcentage($course);

        Enrollment::updateOrCreate(
            ['user_id' => $c->userId, 'course_id' => $c->courseId],
            ['progress' => $percent, 'completed' => $percent == 100],
        );
    }
}