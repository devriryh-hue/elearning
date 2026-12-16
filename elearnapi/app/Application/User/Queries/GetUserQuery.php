<?php
// app/Application/User/Queries/GetUserQuery.php
namespace App\Application\User\Queries;

final readonly class GetUserQuery
{
    public function __construct(public int $userId) {}
}