<?php
// app/Application/Dashboard/Queries/GetDashboardQuery.php
namespace App\Application\Dashboard\Queries;

final readonly class GetDashboardQuery
{
    public function __construct(public int $userId) {}
}