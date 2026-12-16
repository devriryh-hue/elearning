<?php
// app/Application/Goal/Queries/ListGoalsQuery.php
namespace App\Application\Goal\Queries;

final readonly class ListGoalsQuery
{
    public function __construct(public int $userId) {}
}