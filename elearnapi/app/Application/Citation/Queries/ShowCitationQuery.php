<?php
// app/Application/Citation/Queries/GetCitationQuery.php
namespace App\Application\Citation\Queries;

use App\Models\Citation;

final readonly class ShowCitationQuery
{
    public function __construct(
        public Citation $citation
    ) {
         
    }
}