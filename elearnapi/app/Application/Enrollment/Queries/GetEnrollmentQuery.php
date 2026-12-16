<?php
// Queries/GetEnrollmentQuery.php
namespace App\Application\Enrollment\Queries;

final readonly class GetEnrollmentQuery
{
    public function __construct(public int $userId, public int $courseId) {}
}