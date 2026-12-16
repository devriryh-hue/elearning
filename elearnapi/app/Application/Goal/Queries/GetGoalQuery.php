<?php
// app/Application/Goal/Queries/GetGoalQuery.php
namespace App\Application\Goal\Queries;

final readonly class GetGoalQuery
{
    public function __construct(public int $userId, public int $goalId) {}
}