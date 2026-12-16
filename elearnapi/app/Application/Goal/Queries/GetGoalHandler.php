<?php
// app/Application/Goal/Queries/GetGoalHandler.php
namespace App\Application\Goal\Queries;

use App\Models\Goal;
use App\Services\GoalProgressService;

final class GetGoalHandler
{
    public function __construct(private GoalProgressService $progress) {}

    public function __invoke(GetGoalQuery $query): array
    {
        $goal = Goal::where('user_id', $query->userId)->with('category')->findOrFail($query->goalId);
        $data = $this->progress->forGoal($goal);

        return $data + [
            'days_left' => $goal->daysLeft(),
            'mastered'  => $data['weak']->isEmpty(),
            'category'  => $goal->category?->only(['id', 'name', 'color']),
        ];
    }
}