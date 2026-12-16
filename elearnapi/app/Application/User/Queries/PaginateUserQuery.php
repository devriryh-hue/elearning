<?php
// app/Application/Citation/Queries/GetCitationQuery.php
namespace App\Application\User\Queries;

use App\Models\User;

final readonly class PaginateUserQuery
{
    public function __construct(
        public int $per_page=5,
        public ?string $search='',
        public ?string $cacheKey='',
        public ?string $role='professor',
    ) {}
}