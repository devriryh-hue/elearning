<?php
// app/Application/Quizze/Commands/CreateQuizzeCommand.php
namespace App\Application\Quizze\Commands;

use Illuminate\Http\UploadedFile;

final readonly class CreateQuizzeCommand
{
    public function __construct(
        public string $question,
        public string $type='single',
        public json $options,
        public int $lesson_id,
        public ?int $position,
        public ?int $points,
        public ?int $note,
    ) {}
}