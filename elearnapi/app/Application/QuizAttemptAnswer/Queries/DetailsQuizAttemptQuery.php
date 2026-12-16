<?php
// app/Application/Citation/Commands/CreateCitationCommand.php
namespace App\Application\QuizAttemptAnswer\Queries;

use Illuminate\Http\UploadedFile;
use App\Models\Quiz_attempt;

final readonly class DetailsQuizAttemptQuery{
    public function __construct
    (
        public Quiz_attempt $attempt
        )
        {

    }
}