<?php
// app/Application/Goal/Commands/UpdateGoalCommand.php
namespace App\Application\Goal\Commands;

use App\Application\Goal\GoalData;

final readonly class UpdateGoalCommand
{
    public function __construct(public int $userId, public int $goalId, public GoalData $data) {}
}