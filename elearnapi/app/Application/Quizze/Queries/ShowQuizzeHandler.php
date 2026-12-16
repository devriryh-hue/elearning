<?php
// app/Application/Quizze/Queries/GetQuizzeQuery.php
namespace App\Application\Quizze\Queries;

use App\Models\Quizze;
use Illuminate\Support\Facades\Cache;

final readonly class ShowQuizzeHandler
{
    public function __invoke(ShowQuizzeQuery $query) {
        $Quizze = $query->Quizze;
        return $Quizze->load('lesson');
    }
}