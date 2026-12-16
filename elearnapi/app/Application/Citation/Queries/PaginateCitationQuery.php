<?php
// app/Application/Citation/Queries/GetCitationQuery.php
namespace App\Application\Citation\Queries;

use App\Models\Citation;

final readonly class PaginateCitationQuery
{
    public function __construct(
        public int $per_page=5,
        public ?string $search='',
        public string $cacheKey='',
    ) {}
}