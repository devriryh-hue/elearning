<?php
namespace App\Application\GoalCategory\Commands;

use App\Application\GoalCategory\Commands\DeleteGoalCategoryCommand;
use App\Domain\GoalCategory\Repositories\GoalCategoryRepositoryInterface;

class DeleteGoalCategoryHandler
{
    protected $repository;

    public function __construct(
        GoalCategoryRepositoryInterface $repository
    ) {
        $this->repository = $repository;
    }

    public function handle(DeleteGoalCategoryCommand $command)
    {
        return $this->repository->delete(
            $command->userId,
            $command->categoryId
        );
    }
}