<?php
// app/Application/Goal/Queries/GetGoalsOverviewHandler.php
namespace App\Application\Goal\Queries;

use App\Models\Goal;
use App\Services\GoalProgressService;

final class GetGoalsOverviewHandler
{
    public function __construct(private GoalProgressService $progress) {}

    public function __invoke(GetGoalsOverviewQuery $query): array
    {
        /*$goals = $request->user()->goals()
        ->with('category')
        ->where('status', '!=', 'archived')
        ->get();*/
        $goals = Goal::where('user_id', $query->userId)->with('category')->where('status', '!=', 'archived')->get();
        $items = $goals->map(function (Goal $goal) {
            $d         = $this->progress->forGoal($goal, 8);
            $evolution = collect($d['evolution']);
            $weekAgo   = $evolution->get($evolution->count() - 2)['progress'] ?? $d['progress'];

            return [
                'id'        => $goal->id,
                'title'     => $goal->title,
                'deadline'  => $goal->deadline?->toDateString(),
                'days_left' => $goal->daysLeft(),
                'progress'  => $d['progress'],
                'trend'     => $d['progress'] - $weekAgo,
                'mastered'  => $d['weak']->isEmpty(),
                'weak'      => $d['weak'],
                'courses'   => $d['courses'],
                'evolution' => $d['evolution'],
                'category'  => $goal->category?->only(['id', 'name', 'color']),
                'refresh_days' => $goal->refresh_days ?? 30,
            ];
        });

        $today = $items
            ->flatMap(fn($g) => $g['weak']->map(fn($l) => $l + [
                'goal'      => $g['title'],
                'goal_id'   => $g['id'],
                'days_left' => $g['days_left'],
            ]))
            ->unique('lesson_id')
            ->sortBy([
                fn($a, $b) => ($a['days_left'] ?? PHP_INT_MAX) <=> ($b['days_left'] ?? PHP_INT_MAX),
                fn($a, $b) => $a['progress'] <=> $b['progress'],
            ])
            ->take(5)
            ->values();

        // un résumé par catégorie (les catégories sans objectif n'apparaissent pas)
        $categories = $items
            ->groupBy(fn($g) => $g['category']['id'] ?? 0)
            ->map(function ($group) {
                $cat = $group->first()['category'];

                return [
                    'id'               => $cat['id'] ?? null,
                    'name'             => $cat['name'] ?? 'Sans catégorie',
                    'color'            => $cat['color'] ?? '#6c757d',
                    'count'            => $group->count(),
                    'average_progress' => (int) round($group->avg('progress')),
                    'mastered'         => $group->where('mastered', true)->count(),
                ];
            })
            ->values();

        return [
            'summary' => [
                'active'           => $items->count(),
                'average_progress' => round($items->avg('progress') ?? 0),
                'late'             => $items->filter(fn($g) => $g['days_left'] !== null
                    && $g['days_left'] < 0 && ! $g['mastered'])->count(),
                'mastered'         => $items->where('mastered', true)->count(),
            ],
            'today'      => $today,
            'categories' => $categories,
            'goals'      => $items->values(),
        ];
    }
}
