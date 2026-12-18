<?php
// app/Http/Requests/StoreLessonRequest.php
namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreLessonRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'title'       => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'video_url' => ['nullable', 'string'],
            'course_id'  => ['required', 'exists:courses,id'],
            'pdf'         => ['nullable', 'file', 'mimes:pdf', 'max:10240'],
            ];
    }
}