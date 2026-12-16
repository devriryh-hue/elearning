<?php
// app/Application/Goal/Commands/CreateGoalCommand.php
namespace App\Application\Goal\Commands;

use App\Application\Goal\GoalData;

final readonly class CreateGoalCommand
{
    public function __construct(public int $userId, public GoalData $data) {}
}