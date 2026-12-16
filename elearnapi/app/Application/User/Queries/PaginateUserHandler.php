<?php
// app/Application/User/Queries/PaginateUserQuery.php
namespace App\Application\User\Queries;

use App\Models\User;
use Illuminate\Support\Facades\Cache;

final readonly class PaginateUserHandler
{
    public function __invoke(PaginateUserQuery $query) {
        $search = $query->search;
        $cacheKey = $query->cacheKey;
        $perPage = $query->per_page;
        $role = $query->role;

        $users = Cache::remember(
            $cacheKey,
            60,
            function () use ($role, $perPage) {
                return User::where('role', $role)->paginate($perPage);
            }
        );
        return $users;
    }
}