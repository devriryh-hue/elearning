<?php
// app/Application/Citation/Queries/GetCitationHandler.php
namespace App\Application\Citation\Queries;

use App\Models\Citation;

final class GetCitationHandler
{
    public function __invoke(GetCitationQuery $query): Citation
    {
        return Citation::with('lesson:id,title')
            ->findOrFail($query->citationId);
    }
}