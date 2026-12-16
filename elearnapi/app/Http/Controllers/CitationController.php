<?php

namespace App\Http\Controllers;

use App\Application\Bus\CommandBus;
use App\Application\Bus\QueryBus;
use App\Application\Citation\Commands\CreateCitationCommand;
use App\Application\Citation\Commands\DeleteCitationCommand;
use App\Application\Citation\Commands\UpdateCitationCommand;
use App\Application\Citation\Queries\GetCitationQuery;
use App\Application\Citation\Queries\LessonCitationQuery;
use App\Application\Citation\Queries\ShowCitationQuery;
use App\Application\Citation\Queries\PaginateCitationQuery;

use App\Http\Requests\StoreCitationRequest;
use App\Http\Requests\UpdateCitationRequest;
use App\Models\Citation;
use App\Models\Lesson;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

class CitationController extends Controller
{
    public function __construct(
        private CommandBus $commandBus,
        private QueryBus $queryBus,
    ) {}
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        //
        $page = $request->input('page', 1);
        $perPage = $request->input('per_page', 5);
        $search = $request->input('search', '');

        $cacheKey = "citations_page_{$page}_perpage_{$perPage}_search_" . md5($search);
        
        $citations = $this->queryBus->ask(new PaginateCitationQuery($perPage, $search, $cacheKey));

        return response()->json($citations);
    }
    /**REFRACTORISER */
    public function store(StoreCitationRequest $request)
    {
        $citationId = $this->commandBus->dispatch(new CreateCitationCommand(
            $request->validated('lesson_id'),
            $request->validated('citation'),
        ));

        $citation = $this->queryBus->ask(new GetCitationQuery($citationId));

        return response()->json($citation, 201);
    }
    /**
     * Display the specified resource.
     */
    public function show(Citation $citation)
    {
        //
        $citation = $this->queryBus->ask(new ShowCitationQuery($citation));
        return $citation;
        //return $courses->load('teacher');
    }
    public function update(UpdateCitationRequest $request, Citation $citation)
    {
        $citation = $this->commandBus->dispatch(new UpdateCitationCommand(
            $citation,
            $request->validated('lesson_id'),
            $request->validated('citation')
        ));

        return response()->json($citation);
    }
    public function destroy(Citation $citation)
    {
        //
        $this->commandBus->dispatch(new DeleteCitationCommand(
            $citation
        ));
        return response()->json([
            'message' => 'Cours supprimé'
        ]);
    }
    public function lescitations(Lesson $lesson)
    {
        //
        //$lescitations = Citation::where('lesson_id', $lesson->id)->get();
        $citation = $this->queryBus->ask(new LessonCitationQuery($lesson));

        return response()->json([
            'citation' => $citation
        ]);
    }
    /**REFRACTORISER */
}
