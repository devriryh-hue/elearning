<?php
// app/Application/Quizze/Commands/CreateQuizzeHandler.php
namespace App\Application\Quizze\Commands;

use App\Models\Quizze;
use Illuminate\Support\Facades\DB;

final class CreateQuizzeHandler
{
    public function __invoke(CreateQuizzeCommand $command): int
    {
        $quizze = DB::transaction(function () use ($command) {
            $lessonId = $command->lesson_id;

            // dernière question de la leçon : elle pointe maintenant vers la nouvelle
            $last = Quizze::where('lesson_id', $lessonId)->orderByDesc('position')->first();
            $position = $last ? $last->position + 1 : 1;
            $last?->update(['next_position' => $position]);

            return Quizze::create([
                'question'      => $command->question,
                'type'          => $command->type ?? 'single',
                'options'       => $command->options ?? [],
                'lesson_id'     => $lessonId,
                'position'      => $position,
                'points'        => $command->points ?? 3,
                'next_position' => 0,
                'note'          => $command->note ?? '',
            ]);
        });
        return $quizze;
    }
}