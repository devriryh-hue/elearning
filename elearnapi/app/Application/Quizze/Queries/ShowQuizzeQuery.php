<?php
// app/Application/Quizze/Queries/GetQuizzeQuery.php
namespace App\Application\Quizze\Queries;

use App\Models\Quizze;

final readonly class ShowQuizzeQuery
{
    public function __construct(
        public Quizze $Quizze
    ) {
         
    }
}