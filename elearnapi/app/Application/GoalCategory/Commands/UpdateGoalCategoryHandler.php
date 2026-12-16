<?php
namespace App\Application\GoalCategory\Commands;

use App\Application\GoalCategory\Commands\UpdateGoalCategoryCommand;
use App\Domain\GoalCategory\Repositories\GoalCategoryRepositoryInterface;

class UpdateGoalCategoryHandler
{
    protected $repository;

    public function __construct(
        GoalCategoryRepositoryInterface $repository
    ) {
        $this->repository = $repository;
    }

    public function handle(UpdateGoalCategoryCommand $command)
    {
        return $this->repository->update(
            $command->userId,
            $command->categoryId,
            $command->data
        );
    }
}