<?php
namespace App\Application\QuizzeImage\Handlers;

use Illuminate\Support\Str;
use App\Application\QuizzeImage\Commands\CreateQuizzeImageCommand;
use App\Domain\QuizzeImage\Repositories\QuizzeImageRepositoryInterface;

class CreateQuizzeImageHandler
{
    protected $repository;

    public function __construct(
        QuizzeImageRepositoryInterface $repository
    ) {
        $this->repository = $repository;
    }

    public function handle(CreateQuizzeImageCommand $command)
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