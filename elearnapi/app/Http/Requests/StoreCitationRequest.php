<?php
// app/Http/Requests/StoreCourseRequest.php
namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreCitationRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'citation' => ['required', 'string'],
            'lesson_id'  => ['required', 'integer']
        ];
    }
}