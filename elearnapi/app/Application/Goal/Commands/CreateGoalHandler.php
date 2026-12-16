<?php
// app/Application/Goal/Commands/CreateGoalHandler.php
namespace App\Application\Goal\Commands;

use App\Models\Goal;
use Illuminate\Support\Facades\DB;

final class CreateGoalHandler
{
    public function __invoke(CreateGoalCommand $c): int
    {
        return DB::transaction(function () use ($c) {
            $goal = Goal::create([
                'user_id'          => $c->userId,
                'title'            => $c->data->title,
                'description'      => $c->data->description,
                'deadline'         => $c->data->deadline,
                'goal_category_id' => $c->data->categoryId,
                'refresh_days'     => $c->data->refreshDays,
            ]);

            $goal->syncCourses($c->data->courses);

            return $goal->id;
        });
    }
}