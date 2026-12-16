<?php
// app/Application/Citation/Queries/GetCitationQuery.php
namespace App\Application\Citation\Queries;

use App\Models\Citation;
use Illuminate\Support\Facades\Cache;

final readonly class ShowCitationHandler
{
    public function __invoke(ShowCitationQuery $query) {
        $citation = $query->citation;
        return $citation->load('lesson');
    }
}