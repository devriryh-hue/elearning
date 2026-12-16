<?php
namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateGoalCategoryRequest extends FormRequest
{
    public function rules()
    {
        return [
            'name' => [
                'required',
                'string',
                'max:60',
                Rule::unique('goal_categories', 'name')
                    ->where('user_id', $this->user()->id)
            ],
            'color' => [
                'nullable',
                'regex:/^#[0-9a-fA-F]{6}$/'
            ]
        ];
    }
}