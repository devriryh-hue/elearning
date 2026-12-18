<?php
namespace App\Application\QuizzeImage\Commands;

use Illuminate\Http\UploadedFile;

class CreateQuizzeImageCommand
{
    public function __construct(
        public int $quizzeId,
        public UploadedFile $image,
        public string $collection
    ) {
    }
}