<?php
namespace App\Domain\GoalCategory\Repositories;

interface GoalCategoryRepositoryInterface
{
    public function getByUser(int $userId);

    public function update(int $userId, int $categoryId, array $data);

public function delete(int $userId, int $categoryId);
}