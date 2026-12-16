<?php
namespace App\Infrastructure\Persistence\Eloquent;

use App\Models\GoalCategory;
use App\Domain\GoalCategory\Repositories\GoalCategoryRepositoryInterface;

class GoalCategoryRepository implements GoalCategoryRepositoryInterface
{
    public function getByUser(int $userId)
    {
        return GoalCategory::where('user_id', $userId)
            ->withCount('goals')
            ->orderBy('name')
            ->get();
    }
    public function update(int $userId, int $categoryId, array $data)
    {
        $category = GoalCategory::where('user_id', $userId)
            ->findOrFail($categoryId);

        $category->update($data);

        return $category->fresh();
    }

    public function delete(int $userId, int $categoryId)
    {
        $category = GoalCategory::where('user_id', $userId)
            ->findOrFail($categoryId);

        return $category->delete();
    }
}