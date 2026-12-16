<?php
// app/Application/Goal/Commands/UpdateGoalHandler.php
namespace App\Application\Goal\Commands;

use App\Models\Goal;
use Illuminate\Support\Facades\DB;

final class UpdateGoalHandler
{
    public function __invoke(UpdateGoalCommand $c): void
    {
        // le filtre sur user_id garantit qu'on ne modifie que ses propres objectifs (404 sinon)
        $goal = Goal::where('user_id', $c->userId)->findOrFail($c->goalId);

        DB::transaction(function () use ($goal, $c) {
            $goal->update([
                'title'            => $c->data->title,
                'description'      => $c->data->description,
                'deadline'         => $c->data->deadline,
                'goal_category_id' => $c->data->categoryId,
                'refresh_days'     => $c->data->refreshDays,
            ]);

            $goal->syncCourses($c->data->courses);
        });
    }
}