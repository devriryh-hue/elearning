<?php
// app/Application/Goal/Queries/GetGoalsOverviewQuery.php
namespace App\Application\Goal\Queries;

final readonly class GetGoalsOverviewQuery
{
    public function __construct(public int $userId) {}
}