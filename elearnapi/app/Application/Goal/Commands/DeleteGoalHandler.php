<?php
// app/Application/Goal/Commands/DeleteGoalHandler.php
namespace App\Application\Goal\Commands;

use App\Models\Goal;

final class DeleteGoalHandler
{
    public function __invoke(DeleteGoalCommand $c): void
    {
        Goal::where('user_id', $c->userId)->findOrFail($c->goalId)->delete();
    }
}