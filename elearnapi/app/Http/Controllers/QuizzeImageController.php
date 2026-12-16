<?php
// app/Http/Controllers/QuizzeImageController.php
namespace App\Http\Controllers;
use App\Application\Bus\CommandBus;
use App\Application\QuizzeImage\Commands\CreateQuizzeImageCommand;
use App\Application\QuizzeImage\Commands\DestroyOptionQuery;
use App\Application\QuizzeImage\Commands\DestroyQuestionQuery;
use App\Models\Quizze;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class QuizzeImageController extends Controller
{
     public function __construct(private CommandBus $commands) {}

    public function store(Request $request, Quizze $quizze)
{
    // TODO : réserver aux professeurs / administrateurs

    $data = $request->validate([
        'image' => [
            'required',
            'image',
            'mimes:jpg,jpeg,png,webp',
            'max:2048'
        ],
        'collection' => [
            'required',
            Rule::in(['question_image', 'option_images'])
        ],
    ]);

    $result = $this->commands->dispatch(
        new CreateQuizzeImageCommand(
            $quizze->id,
            $request->file('image'),
            $data['collection']
        )
    );

    return response()->json($result, 201);
}
    public function destroyOptionImage(Quizze $quizze, int $mediaId)
    {
                            // supprime aussi le fichier
        $this->commands->dispatch(new DestroyOptionQuery(
            $quizze,
            $mediaId
        ));
        return response()->noContent();
    }

    public function destroyQuestionImage(Quizze $quizze)
    {
        $this->commands->dispatch(new DestroyQuestionQuery(
            $quizze
        ));
        //$quizze->clearMediaCollection('question_image');

        return response()->noContent();
    }
}