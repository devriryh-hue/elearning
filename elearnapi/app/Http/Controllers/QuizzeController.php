<?php

namespace App\Http\Controllers;

use App\Application\Bus\CommandBus;
use App\Application\Bus\QueryBus;
use App\Application\Quizze\Commands\CreateQuizzeCommand;
use App\Application\Quizze\Commands\DeleteQuizzeCommand;
use App\Application\Quizze\Commands\UpdateQuizzeCommand;
use App\Application\Quizze\Queries\AllQuizzeQuery;
use App\Application\Quizze\Queries\GetQuizzeQuery;
use App\Application\Quizze\Queries\PaginateQuizzeQuery;
use App\Application\Quizze\Queries\ShowQuizzeQuery;
use App\Http\Requests\QuizzeRequest;
use App\Models\Lesson;
use App\Models\Quizze;
use App\Services\MatchingGrader;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;


class QuizzeController extends Controller
{
    public function __construct(
        private CommandBus $commandBus,
        private QueryBus $queryBus,
    ) {}
    public function showByPosition(Lesson $lesson, int $position)
    {

        $quiz = $lesson->quizzes()
            ->where('position', $position)
            ->firstOrFail();
        $sum_position = $lesson->quizzes()
            ->max('position');

        return [$quiz->playerPayload(), $sum_position, $lesson->title, $lesson];
    }
    
    /**
     * Display a listing of the resource.
     REFRACTORING
     */
    public function getAllQuizz()
    {
        $quizzes = $this->queryBus->ask(new AllQuizzeQuery());

        return response()->json($quizzes);
    }
    public function index()
    {
        //
        $page = request('page', 1);
        $perPage = request('per_page', 5);

        $cacheKey = "Quizzes_page_{$page}_perpage_{$perPage}";

        $quizzes = $this->queryBus->ask(new PaginateQuizzeQuery($perPage, $search, $cacheKey));


        return response()->json($quizzes);
    }
    public function store(QuizzeRequest $request)
    {
        $quizze = $this->commandBus->dispatch(new CreateQuizzeCommand(
            $request->validated('question'),
            $request->validated('type'),
            $request->validated('options'),
            $request->validated('lesson_id'),
            $request->validated('position'),
            $request->validated('points'),
            $request->validated('note'),
        ));

        //$quizze = $this->queryBus->ask(new GetQuizzeQuery($quizzeId));

        return response()->json($quizze, 201);
    }
    public function update(QuizzeRequest $request, Quizze $quizze)
    {
        $data = $request->validated();

        $citation = $this->commandBus->dispatch(new UpdateQuizzeCommand(
            $quizze,
            $request->validated('question'),
            $request->validated('type'),
            $request->validated('options'),
            $request->validated('lesson_id'),
            $request->validated('position'),
            $request->validated('points'),
            $request->validated('note'),
        ));

        return response()->json($citation);
    }
    public function show(Quizze $quizze)
    {
        //
        $lesson = $this->queryBus->ask(new ShowQuizzeQuery($quizze));
        return $lesson;
        //return $courses->load('teacher');
    }
    public function destroy(Quizze $quizze)
    {
        //
        $this->commandBus->dispatch(new DeleteQuizzeCommand(
            $quizze
        ));
        return response()->json([
            'message' => 'Lesson supprimé'
        ]);
    }
    /**
     FIN REFRACTORING
     * Store a newly created resource in storage.
     */
    /*
    public function store(QuizzeRequest $request)
{
    $data = $request->validated();

    $quizze = DB::transaction(function () use ($data) {
        $lessonId = $data['lesson_id'];

        // dernière question de la leçon : elle pointe maintenant vers la nouvelle
        $last = Quizze::where('lesson_id', $lessonId)->orderByDesc('position')->first();
        $position = $last ? $last->position + 1 : 1;
        $last?->update(['next_position' => $position]);

        return Quizze::create([
            'question'      => $data['question'],
            'type'          => $data['type'] ?? 'single',
            'options'       => $data['options'] ?? [],
            'lesson_id'     => $lessonId,
            'position'      => $position,
            'points'        => $data['points'] ?? 3,
            'next_position' => 0,
            'note'          => $data['note'] ?? '',
        ]);
    });

    return response()->json($quizze, 201);
}
*/
/*
public function update(QuizzeRequest $request, Quizze $quizze)
{
    $data = $request->validated();

    // Le type n'est volontairement pas modifiable : changer le format des options
    // casserait l'affichage des tentatives déjà enregistrées.
    $quizze->update([
        'question'  => $data['question'],
        'options'   => $data['options'],
        'lesson_id' => $data['lesson_id'],
        'points'    => $data['points'] ?? $quizze->points,
        'note'      => $data['note'] ?? '',
    ]);

    return response()->json($quizze->load('lesson'), 200);
}
    */
    /**
     * Display the specified resource.
     */
/*
    public function show(Request $request, Quizze $quizze)
    {
        
        return $quizze->load('lesson');
    }
*/

    /**
     * Remove the specified resource from storage.
     */
    /*
    public function destroy(Quizze $quizze)
    {
        //
        $quizze->delete();

        return response()->json([
            'message' => 'Quiz supprimé'
        ]);
    }
        */
    // Exemple de contrôleur
    /*
    public function check(Request $request, Quizze $quiz, MatchingGrader $grader)
    {
        abort_unless($quiz->type === 'matching', 404);

        $data = $request->validate([
            'pairs'   => ['required', 'array'],
            'pairs.*' => ['string'],
        ]);

        return response()->json($grader->grade($quiz, $data['pairs']));
    }
    */
}
