<?php
// app/Http/Requests/QuizImportRequest.php
namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class QuizImportRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;   // TODO : réserver aux professeurs / administrateurs
    }

    public function rules(): array
    {
        return [
            'json_file'    => ['required', 'file'],
            'lesson_title' => ['required', 'string'],
            'course_id'    => ['nullable'],                      // le front peut envoyer "null"
            'cours_title'  => ['nullable', 'string', 'max:255'],
        ];
    }
}