<?php
// app/Application/Course/Queries/GetCourseQuery.php
namespace  App\Application\User\Queries;

//use App\Application\Queries\User\AllUserQuery;
use App\Models\User;
use Illuminate\Support\Facades\Cache;

final readonly class AllUserHandler
{
    public function __invoke(AllUserQuery $query) {
        $users = Cache::remember('users_list', 60, function () {
            return User::all();
        });

        return $users;
    }
}