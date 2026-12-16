<?php

namespace App\Http\Controllers;

use App\Application\Bus\CommandBus;
use App\Application\Bus\QueryBus;
use App\Application\User\Commands\CreateUserCommand;
use App\Application\User\Queries\AllUserQuery;
use App\Application\User\Queries\GetUserQuery;
use App\Application\User\Queries\PaginateUserQuery;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

class UserController extends Controller
{
    public function __construct(
        private CommandBus $commandBus,
        private QueryBus $queryBus,
    ) {}
    public function getAllUsers()
    {
        $users = $this->queryBus->ask(new AllUserQuery());

        return response()->json($users);
    }
    /**
     * Display a listing of the resource.
     */
    /*
    public function index()
    {
        //
        $page = request('page', 1);
        $perPage = request('per_page', 5);
        $role = request('role', 'professor'); // Default role is 'professor'

        $users = Cache::remember(
            "users_page_{$page}_perpage_{$perPage}_role_{$role}",
            60,
            function () use ($role, $perPage) {
                return User::where('role', $role)->paginate($perPage);
            }
        );

        return response()->json($users);
    }
        */
    public function index(Request $request)
    {
        //
        $page = request('page', 1);
        $perPage = request('per_page', 5);
        $role = request('role', 'professor'); // Default role is 'professor'
        $cacheKey = "users_page_{$page}_perpage_{$perPage}_role_{$role}";

        $users = $this->queryBus->ask(new PaginateUserQuery($perPage, '', $cacheKey, $role));

        return response()->json($users);
    }
    /**
     * Store a newly created resource in storage.
     */
    /*public function store(Request $request)
    {
        //
        $validated = $request->validate([
            'name' => 'required',
            'email' => 'required|email|unique:users,email',
            'role' => 'required',
            'password' => 'required|min:6'
        ]);

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => bcrypt($validated['password']),
            'role' => $validated['role']
        ]);
        //Ajout de l'avatar
        if ($request->hasFile('avatar')) {
            $user->addMediaFromRequest('avatar')
                ->toMediaCollection('avatar');
        }
        $user->avatar = $user->getFirstMediaUrl('avatar');
        return response()->json($user, 201);
    }*/
    public function store(Request $request)
    {
        $userId = $this->commandBus->dispatch(new CreateUserCommand(
            name: $request->validated('name'),
            email: $request->validated('email'),
            password: $request->validated('password'),
            role: $request->validated('role'),
            avatar: $request->file('avatar'),
        ));

        $user = $this->queryBus->ask(new GetUserQuery($userId));

        return response()->json($user, 201);
    }
    /**
     * Display the specified resource.
     */
    /*
    public function show(User $user)
    {
        //
        return $user;
    }
*/
    public function show(User $user)
    {
        //
        $user = $this->queryBus->ask(new GetUserQuery($user->id));
        return $user;
        //return $courses->load('teacher');
    }
    /**
     * Update the specified resource in storage.
     */
/*
    public function update(Request $request, User $user)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'role' => 'required|string|max:255',
            'password' => 'nullable|string|min:6',
            'avatar' => 'nullable|file|mimes:jpg,jpeg,png|max:10240',
        ]);

        $user->update($validated);

        if ($request->hasFile('avatar')) {
            $user
                ->addMediaFromRequest('avatar')
                ->toMediaCollection('avatar');
        }

        return response()->json($user);
    }
        */
    /**
     * Remove the specified resource from storage.
     */
    /*
    public function destroy(User $user)
    {
        //
        $user->delete();

        return response()->json([
            'message' => 'Utilisateur supprimé'
        ]);
    }
        */
}
