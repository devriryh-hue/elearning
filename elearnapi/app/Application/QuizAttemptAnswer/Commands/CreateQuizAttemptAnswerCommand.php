<?php
// app/Application/Citation/Commands/CreateCitationCommand.php
namespace App\Application\QuizAttemptAnswer\Commands;

use Illuminate\Http\UploadedFile;
use App\Models\Quiz_attempt;

final readonly class CreateQuizAttemptAnswerCommand
{
    public function __construct(
        public ?int $quiz_id,
        public Quiz_attempt $attempt,
        public array|string|null $selected_answer,
        public ?int $userId
    ) {}
}