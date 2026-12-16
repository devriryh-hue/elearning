<?php
// app/Application/Quizze/Queries/GetQuizzeQuery.php
namespace App\Application\Quizze\Queries;

use App\Models\Quizze;

final readonly class PaginateQuizzeQuery
{
    public function __construct(
        public int $per_page=5,
        public ?string $search='',
        public string $cacheKey='',
    ) {}
}