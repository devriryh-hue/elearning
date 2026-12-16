<?php
// app/Application/Quizze/Commands/CreateQuizzeCommand.php
namespace App\Application\Quizze\Commands;

//use Illuminate\Http\UploadedFile;
use App\Models\Quizze;

final readonly class UpdateQuizzeCommand
{
    public function __construct(
        public Quizze $cit,
        public string $question,
        public string $type='single',
        public ?array $options,
        public int $lesson_id,
        public ?int $position,
        public ?int $points,
        public ?int $note,
    ) {}
}