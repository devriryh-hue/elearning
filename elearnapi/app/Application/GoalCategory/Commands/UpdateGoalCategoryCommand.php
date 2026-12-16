<?php
namespace App\Application\GoalCategory\Commands;

class UpdateGoalCategoryCommand
{
    public int $userId;
    public int $categoryId;
    public array $data;

    public function __construct(
        int $userId,
        int $categoryId,
        array $data
    ) {
        $this->userId = $userId;
        $this->categoryId = $categoryId;
        $this->data = $data;
    }
}