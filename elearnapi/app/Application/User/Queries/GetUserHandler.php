<?php
// app/Application/User/Queries/GetUserHandler.php
namespace App\Application\User\Queries;

use App\Models\User;

final class GetUserHandler
{
    public function __invoke(GetUserQuery $query): User
    {
        return User::findOrFail($query->userId);
    }
}