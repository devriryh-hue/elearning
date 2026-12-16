<?php
// app/Http/Controllers/GoalCategoryController.php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class GoalCategoryControllerOLD extends Controller
{
    public function index(Request $request)
    {
        //return $request->user()->get();
        return $request->user()->goalCategories()->withCount('goals')->orderBy('name')->get();
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name'  => ['required', 'string', 'max:60',
                Rule::unique('goal_categories', 'name')->where('user_id', $request->user()->id)],
            'color' => ['nullable', 'regex:/^#[0-9a-fA-F]{6}$/'],
        ]);

        $category = $request->user()->goalCategories()->create([
            'name'  => $data['name'],
            'color' => $data['color'] ?? '#6c757d',
        ]);

        return response()->json($category, 201);
    }

    public function update(Request $request, int $id)
    {
        $category = $request->user()->goalCategories()->findOrFail($id);

        $data = $request->validate([
            'name'  => ['sometimes', 'required', 'string', 'max:60',
                Rule::unique('goal_categories', 'name')
                    ->where('user_id', $request->user()->id)->ignore($category->id)],
            'color' => ['sometimes', 'regex:/^#[0-9a-fA-F]{6}$/'],
        ]);

        $category->update($data);

        return response()->json($category);
    }

    public function destroy(Request $request, int $id)
    {
        $request->user()->goalCategories()->findOrFail($id)->delete();

        return response()->noContent();
    }
}