<?php

namespace App\Http\Controllers;

use App\Application\Bus\CommandBus;
use App\Application\Bus\QueryBus;
use App\Application\Goal\Commands\CreateGoalCommand;
use App\Application\Goal\Commands\DeleteGoalCommand;
use App\Application\Goal\Commands\UpdateGoalCommand;
use App\Application\Goal\Queries\GetGoalQuery;
use App\Application\Goal\Queries\GetGoalsOverviewQuery;
use App\Application\Goal\Queries\ListGoalsQuery;
use App\Http\Requests\GoalRequest;
use Illuminate\Http\Request;

class GoalController extends Controller
{
    public function __construct(private CommandBus $commands, private QueryBus $queries) {}

    public function index(Request $request)
    {
        return response()->json($this->queries->ask(new ListGoalsQuery($request->user()->id)));
    }

    public function overview(Request $request)
    {
        return response()->json($this->queries->ask(new GetGoalsOverviewQuery($request->user()->id)));
    }

    public function show(Request $request, int $id)
    {
        return response()->json($this->queries->ask(new GetGoalQuery($request->user()->id, $id)));
    }

    public function store(GoalRequest $request)
    {
        $id = $this->commands->dispatch(new CreateGoalCommand($request->user()->id, $request->toData()));

        return response()->json(['id' => $id], 201);
    }

    public function update(GoalRequest $request, int $id)
    {
        $this->commands->dispatch(new UpdateGoalCommand($request->user()->id, $id, $request->toData()));

        return response()->json(['id' => $id]);
    }

    public function destroy(Request $request, int $id)
    {
        $this->commands->dispatch(new DeleteGoalCommand($request->user()->id, $id));

        return response()->noContent();
    }
}