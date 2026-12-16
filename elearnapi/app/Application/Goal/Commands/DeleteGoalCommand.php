<?php
// app/Application/Goal/Commands/DeleteGoalCommand.php
namespace App\Application\Goal\Commands;

final readonly class DeleteGoalCommand
{
    public function __construct(public int $userId, public int $goalId) {}
}