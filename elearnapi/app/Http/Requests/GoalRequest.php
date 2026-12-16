<?php
// app/Http/Requests/GoalRequest.php
namespace App\Http\Requests;

use App\Application\Goal\GoalData;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class GoalRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'title'            => ['required', 'string', 'max:255'],
            'description'      => ['nullable', 'string'],
            // un objectif existant peut garder une date passée : la règle ne s'applique qu'à la création
            'deadline'         => ['nullable', 'date', ...($this->isMethod('post') ? ['after_or_equal:today'] : [])],
            'goal_category_id' => ['nullable', Rule::exists('goal_categories', 'id')
                                    ->where('user_id', $this->user()->id)],
            'refresh_days'     => ['nullable', 'integer', 'between:0,365'],
            'courses'                     => ['required', 'array', 'min:1'],
            'courses.*.course_id'         => ['required', 'integer', 'exists:courses,id', 'distinct'],
            'courses.*.required_attempts' => ['required', 'integer', 'between:1,20'],
            'courses.*.target_percent'    => ['required', 'integer', 'between:1,100'],
            'courses.*.weight'            => ['required', 'integer', 'between:1,10'],
        ];
    }

    public function toData(): GoalData
    {
        $v = $this->validated();

        return new GoalData(
            title: $v['title'],
            description: $v['description'] ?? null,
            deadline: $v['deadline'] ?? null,
            categoryId: $v['goal_category_id'] ?? null,
            refreshDays: (int) ($v['refresh_days'] ?? 30),
            courses: $v['courses'],
        );
    }
}