<?php
// app/Application/Quizze/Commands/CreateQuizzeHandler.php
namespace App\Application\Quizze\Commands;

use App\Models\Quizze;
use Illuminate\Support\Facades\DB;

final class UpdateQuizzeHandler
{
    public function __invoke(UpdateQuizzeCommand $command): Quizze
    {
         return DB::transaction(function () use ($command) {
            $Quizze = $command->cit;
            $Quizze->update([
                'question'  => $command->question,
                'options'   => $command->options,
                'lesson_id' => $command->lesson_id,
                'points'    => $command->points ?? $Quizze->points,
                'note'      => $command->note ?? '',
            ]);

             return $Quizze;
        });
    }
}