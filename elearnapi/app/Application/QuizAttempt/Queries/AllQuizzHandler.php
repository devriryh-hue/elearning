<?php
// app/Application/Quizze/Queries/GetQuizzeQuery.php
namespace App\Application\QuizAttempt\Queries;

use App\Models\Quiz_attempt;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Cache;

final readonly class AllQuizzHandler
{
    public function __invoke(
        AllQuizzQuery $query
        
    ) {
         $quizzes = Cache::remember('quizAttempt_list', 60, function () {
            return Quiz_attempt::all();
        });
        return $quizzes;
    }
}