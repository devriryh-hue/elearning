<?php
// app/Application/Quizze/Queries/GetQuizzeQuery.php
namespace App\Application\Quizze\Queries;

use App\Models\Quizze;
use Illuminate\Support\Facades\Cache;

final readonly class AllQuizzeHandler
{
    public function __invoke(AllQuizzeQuery $query) {
        $quizzes = Cache::remember('quiz_list', 60, function () {
            return Quizze::all();
        });

        return $quizzes;
    }
}