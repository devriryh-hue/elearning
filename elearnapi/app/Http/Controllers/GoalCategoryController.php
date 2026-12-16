<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Application\GoalCategory\Queries\GetGoalCategoriesQuery;
use App\Application\GoalCategory\Commands\CreateGoalCategoryCommand;
use App\Application\GoalCategory\Commands\UpdateGoalCategoryCommand;
use App\Application\GoalCategory\Commands\DeleteGoalCategoryCommand;

use App\Http\Requests\StoreGoalCategoryRequest;
use App\Http\Requests\UpdateGoalCategoryRequest;

use App\Application\Bus\CommandBus;
use App\Application\Bus\QueryBus;

class GoalCategoryController extends Controller
{
    public function __construct(
        private CommandBus $commandBus,
        private QueryBus $queryBus,
    ) {}

    public function index(Request $request)
    {
        return $this->queryBus->dispatch(
            new GetGoalCategoriesQuery(
                $request->user()->id
            )
        );
    }

    public function store(StoreGoalCategoryRequest $request)
    {
        $data = $request->validated();

        $result = $this->commandBus->dispatch(
            new CreateGoalCategoryCommand(
                $request->user()->id,
                $data['name'],
                $data['color'] ?? '#6c757d'
            )
        );

        return response()->json($result, 201);
    }

    public function update(UpdateGoalCategoryRequest $request, int $id)
{
    $data = $request->validated();

    $result = $this->commandBus->dispatch(
        new UpdateGoalCategoryCommand(
            $request->user()->id,
            $id,
            $data
        )
    );

    return response()->json($result);
}

public function destroy(Request $request, int $id)
{
    $this->commandBus->dispatch(
        new DeleteGoalCategoryCommand(
            $request->user()->id,
            $id
        )
    );

    return response()->noContent();
}
}