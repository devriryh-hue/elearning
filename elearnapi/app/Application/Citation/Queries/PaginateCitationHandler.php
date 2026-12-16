<?php
// app/Application/Citation/Queries/GetCitationQuery.php
namespace App\Application\Citation\Queries;

use App\Models\Citation;
use Illuminate\Support\Facades\Cache;

final readonly class PaginateCitationHandler
{
    public function __invoke(PaginateCitationQuery $query) {
        $search = $query->search;
        $cacheKey = $query->cacheKey;
        $perPage = $query->per_page;
        $citations = Cache::remember($cacheKey, 05, function () use ($search, $perPage) {

            $query = Citation::with('lesson')->latest();

            if (!empty($search)) {
                $query->where('title', 'like', "%{$search}%");
            }

            return $query->paginate($perPage);
        });
        return $citations;
    }
}