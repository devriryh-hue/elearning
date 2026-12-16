<?php
// app/Application/Citation/Queries/GetCitationQuery.php
namespace App\Application\Citation\Queries;

final readonly class GetCitationQuery
{
    public function __construct(public int $citationId) {}
}