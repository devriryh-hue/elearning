<?php
// Queries/GetUserEvaluationQuery.php
namespace App\Application\Enrollment\Queries;

final readonly class GetUserEvaluationQuery
{
    public function __construct(public int $userId) {}
}