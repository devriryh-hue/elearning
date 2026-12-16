<?php
// app/Application/Quizze/Commands/CreateQuizzeHandler.php
namespace App\Application\Quizze\Commands;

use App\Models\Quizze;
use Illuminate\Support\Facades\DB;

final class UpdateQuizzeHandler
{
    public function __invoke(DeleteQuizzeCommand $command): void
    {
         DB::transaction(function () use ($command) {
            $Quizze = $command->Quizze;
            $Quizze->delete();
            });
        return ;
    }
}