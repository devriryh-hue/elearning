<?php
namespace App\Infrastructure\Persistence\Eloquent;

use App\Models\Quizze;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Str;
use App\Domain\QuizzeImage\Repositories\QuizzeImageRepositoryInterface;

class QuizzeImageRepository implements QuizzeImageRepositoryInterface
{
    public function create(
        int $quizzeId,
        UploadedFile $image,
        string $collection,
        string $name
    ) {
        $quizze = Quizze::findOrFail($quizzeId);

        $media = $quizze->addMedia($image)
            ->usingName($name)
            ->usingFileName($name . '.' . $image->extension())
            ->toMediaCollection($collection);

        return [
            'id' => $media->id,
            'url' => $media->getUrl()
        ];
    }
}