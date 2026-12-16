<?php
// app/Http/Requests/UpdateCourseRequest.php
namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateCitationRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'lesson_id'       => ['required', 'integer'],
            'citation' => ['required', 'string'],
        ];
    }
}