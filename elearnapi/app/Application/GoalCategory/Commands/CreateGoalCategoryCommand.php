<?php
namespace App\Application\GoalCategory\Commands;

class CreateGoalCategoryCommand
{
    public $userId;
    public $name;
    public $color;

    public function __construct(
        int $userId,
        string $name,
        string $color
    ) {
        $this->userId = $userId;
        $this->name = $name;
        $this->color = $color;
    }
}