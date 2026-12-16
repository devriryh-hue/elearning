<?php
namespace App\Application\GoalCategory\Commands;

class DeleteGoalCategoryCommand
{
    public int $userId;
    public int $categoryId;

    public function __construct(
        int $userId,
        int $categoryId
    ) {
        $this->userId = $userId;
        $this->categoryId = $categoryId;
    }
}