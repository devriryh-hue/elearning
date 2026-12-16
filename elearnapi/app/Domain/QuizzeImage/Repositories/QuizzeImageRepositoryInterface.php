<?php
namespace App\Domain\QuizzeImage\Repositories;

use Illuminate\Http\UploadedFile;

interface QuizzeImageRepositoryInterface
{
    public function create(
        int $quizzeId,
        UploadedFile $image,
        string $collection,
        string $name
    );
}