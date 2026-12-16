<?php
// app/Application/User/Commands/CreateUserHandler.php
namespace App\Application\User\Commands;

use App\Models\User;
use Illuminate\Support\Facades\DB;

final class CreateUserHandler
{
    public function __invoke(CreateUserCommand $command): int
    {
        return DB::transaction(function () use ($command) {
            $user = User::create([
                'name'       => $command->name,
                'email'      => $command->email,
                'password'   => bcrypt($command->password),
                'role'       => $command->role,
            ]);

            return $user->id;
        });
    }
}