<?php
// app/Application/Quiz/GradedAnswer.php
namespace App\Application\Quiz;

final readonly class GradedAnswer
{
    public function __construct(
        public array $result,      // renvoyé tel quel au client (le front ne change pas)
        public array $selected,    // enregistré dans selected_answer
        public bool $isCorrect,    // vrai seulement si TOUT est juste
        public int $points,
    ) {}
}