<?php
namespace App\Application\GoalCategory\Queries;

use App\Application\GoalCategory\Queries\GetGoalCategoriesQuery;
use App\Domain\GoalCategory\Repositories\GoalCategoryRepositoryInterface;

class GetGoalCategoriesHandler
{
    private GoalCategoryRepositoryInterface $repository;

    public function __construct(GoalCategoryRepositoryInterface $repository)
    {
        $this->repository = $repository;
    }

    public function __invoke(GetGoalCategoriesQuery $query)
    {
        return $this->repository->getByUser($query->userId);
    }
}