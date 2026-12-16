<?php
// app/Application/Quiz/Exceptions/QuizAnswerException.php
namespace App\Application\Quiz\Exceptions;

final class QuizAnswerException extends \DomainException
{
    private function __construct(string $message, public readonly int $status)
    {
        parent::__construct($message);
    }

    public static function notYourAttempt(): self
    {
        return new self("Cette tentative n'appartient pas à l'utilisateur connecté.", 403);
    }

    public static function attemptFinished(): self
    {
        return new self('Tentative déjà terminée.', 409);
    }

    public static function wrongQuestion(): self
    {
        return new self("Cette question ne peut pas recevoir de réponse dans cette tentative.", 404);
    }

    public static function alreadyAnswered(): self
    {
        return new self('Question déjà répondue.', 409);
    }
    public static function invalidAnswer(string $message): self
    {
        return new self($message, 422);
    }
}