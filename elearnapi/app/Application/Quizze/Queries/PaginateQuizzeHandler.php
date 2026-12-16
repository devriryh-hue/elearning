<?php
// app/Application/Quizze/Queries/GetQuizzeQuery.php
namespace App\Application\Quizze\Queries;

use App\Models\Quizze;
use Illuminate\Support\Facades\Cache;

final readonly class PaginateQuizzeHandler
{
    public function __invoke(PaginateQuizzeQuery $query) {
        $search = $query->search;
        $cacheKey = $query->cacheKey;
        $perPage = $query->per_page;
        $Quizzes = Cache::remember(
            $cacheKey,
            60,
            fn() => Quizze::with('lesson')
                ->latest()
                ->paginate($perPage)
        );
        return $Quizzes;
    }
}