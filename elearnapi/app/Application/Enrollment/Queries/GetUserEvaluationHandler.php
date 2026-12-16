<?php
// Queries/GetUserEvaluationHandler.php
namespace App\Application\Enrollment\Queries;

use App\Models\Enrollment;
use Illuminate\Database\Eloquent\Collection;

final class GetUserEvaluationHandler
{
    public function __invoke(GetUserEvaluationQuery $q): Collection
    {
        return Enrollment::where('user_id', $q->userId)
            ->with(['course.lessons.quiz_attemps' => fn ($query) => $query
                ->where('status', 'completed')
                ->where('user_id', $q->userId)])   // seulement les tentatives de cet utilisateur
            ->get();
    }
}