<?php
namespace App\Application\GoalCategory\Commands;

use App\Application\GoalCategory\Commands\CreateGoalCategoryCommand;
use App\Domain\GoalCategory\Repositories\GoalCategoryRepositoryInterface;

class CreateGoalCategoryHandler
{
    protected $repository;

    public function __construct(
        GoalCategoryRepositoryInterface $repository
    ) {
        $this->repository = $repository;
    }

    public function handle(CreateGoalCategoryCommand $command)
    {
        return $this->repository->create([
            'user_id' => $command->userId,
            'name'    => $command->name,
            'color'   => $command->color
        ]);
    }
}