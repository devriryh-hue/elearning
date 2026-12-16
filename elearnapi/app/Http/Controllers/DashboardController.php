<?php

namespace App\Http\Controllers;

use App\Application\Bus\QueryBus;
use App\Application\Dashboard\Queries\GetDashboardQuery;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function __construct(private QueryBus $queries) {}

    public function __invoke(Request $request)
    {
        return response()->json(
            $this->queries->ask(new GetDashboardQuery($request->user()->id))
        );
    }
}