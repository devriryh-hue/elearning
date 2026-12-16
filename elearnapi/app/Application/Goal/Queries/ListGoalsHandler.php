<?php
// app/Application/Goal/Queries/ListGoalsHandler.php
namespace App\Application\Goal\Queries;

use App\Models\Goal;
use App\Services\GoalProgressService;

final class ListGoalsHandler
{
    public function __construct(private GoalProgressService $progress) {}

    public function __invoke(ListGoalsQuery $query): array
    {
        return Goal::where('user_id', $query->userId)
            ->with('category')->latest()->get()
            ->map(function (Goal $goal) {
                $data = $this->progress->forGoal($goal);

                return [
                    'id'        => $goal->id,
                    'title'     => $goal->title,
                    'deadline'  => $goal->deadline?->toDateString(),
                    'days_left' => $goal->daysLeft(),
                    'progress'  => $data['progress'],
                    'mastered'  => $data['weak']->isEmpty(),
                    'category'  => $goal->category?->only(['id', 'name', 'color']),
                ];
            })->all();
    }
}