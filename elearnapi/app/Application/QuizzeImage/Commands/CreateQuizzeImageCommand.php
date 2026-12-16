<?php
namespace App\Application\QuizzeImage\Commands;

use Illuminate\Http\UploadedFile;

class CreateQuizzeImageCommand
{
    public int $quizzeId;
    public UploadedFile $image;
    public string $collection;

    public function __construct(
        int $quizzeId,
        UploadedFile $image,
        string $collection
    ) {
        $this->quizzeId = $quizzeId;
        $this->image = $image;
        $this->collection = $collection;
    }
}