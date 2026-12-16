<?php
namespace App\Application\GoalCategory\Queries;

class GetGoalCategoriesQuery
{
    public $userId;

    public function __construct(int $userId)
    {
        $this->userId = $userId;
    }
}