<?php
namespace App\Application\QuizzeImage\Commands;

use Illuminate\Support\Str;
use App\Application\QuizzeImage\Commands\CreateQuizzeImageCommand;
use App\Domain\QuizzeImage\Repositories\QuizzeImageRepositoryInterface;

class CreateQuizzeImageHandler
{
   
    public function __construct(
        public QuizzeImageRepositoryInterface $repository
    ) {

    }

    public function __invoke(CreateQuizzeImageCommand $command)
    {
        // Nom aléatoire pour ne pas révéler la réponse
        $name = (string) Str::uuid();

        return $this->repository->create(
            $command->quizzeId,
            $command->image,
            $command->collection,
            $name
        );
    }
}