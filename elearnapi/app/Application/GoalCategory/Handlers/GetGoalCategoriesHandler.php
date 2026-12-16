<?php
namespace App\Application\GoalCategory\Handlers;

use App\Domain\GoalCategory\Repositories\GoalCategoryRepositoryInterface;

class GetGoalCategoriesHandler
{
    private GoalCategoryRepositoryInterface $repository;

    public function __construct(GoalCategoryRepositoryInterface $repository)
    {
        $this->repository = $repository;
    }

    public function handle(int $userId)
    {
        return $this->repository->getByUser($userId);
    }
}