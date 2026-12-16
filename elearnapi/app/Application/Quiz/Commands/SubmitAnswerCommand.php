<?php
// app/Application/Quiz/Commands/SubmitAnswerCommand.php
namespace App\Application\Quiz\Commands;

final readonly class SubmitAnswerCommand
{
    /**
     * @param string $type     'matching' | 'ordering' | 'typing' (donné par la route)
     * @param mixed  $payload  pairs (array), order (array) ou answer (string) selon le type
     */
    public function __construct(
        public int $userId,
        public int $attemptId,
        public int $quizId,
        public string $type,
        public mixed $payload,
    ) {}
}