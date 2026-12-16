<?php
// Commands/SyncEnrollmentProgressCommand.php
namespace App\Application\Enrollment\Commands;

final readonly class SyncEnrollmentProgressCommand
{
    public function __construct(public int $userId, public int $courseId) {}
}