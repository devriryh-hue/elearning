<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class QuizzeRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // à restreindre aux professeurs/administrateurs
    }

    private function quizType(): string
    {
        // À la modification, le type du quiz existant prime sur celui envoyé
        return $this->route('quizze')?->type ?? $this->input('type', 'single');
    }

    public function rules(): array
    {
        $rules = [
            'question'  => ['required', 'string'],
            'lesson_id' => ['required', 'integer', 'exists:lessons,id'],
            'points'    => ['nullable', 'integer', 'min:0', 'max:100'],
            'note'      => ['nullable', 'string'],
            'type'      => ['sometimes', Rule::in(['single', 'matching', 'ordering', 'typing'])],
        ];

        return $rules + match ($this->quizType()) {
            'matching' => [
                'options'         => ['required', 'array', 'min:2', 'max:8'],
                'options.*.left'  => ['required', 'string', 'max:255'],
                'options.*.right' => ['required', 'string', 'max:255'],
            ],
            'ordering' => [
                'options'   => ['required', 'array', 'min:2', 'max:12'],
                'options.*' => ['required', 'string', 'max:255'],
            ],
            'typing' => [
                'options'   => ['required', 'array', 'min:1', 'max:10'],
                'options.*' => ['required', 'string', 'max:255'],
            ],
            // question simple : comportement d'origine (options facultatives à la création)
            default => [
                'options' => [$this->isMethod('post') ? 'nullable' : 'required', 'array'],
            ],
        };
    }
}