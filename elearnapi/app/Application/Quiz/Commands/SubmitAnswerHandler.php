<?php
// app/Application/Quiz/Commands/SubmitAnswerHandler.php
namespace App\Application\Quiz\Commands;

use App\Application\Quiz\Exceptions\QuizAnswerException;
use App\Application\Quiz\GradedAnswer;
use App\Models\Quiz_attempt;
use App\Models\Quizze;
use App\Services\MatchingGrader;
use App\Services\OrderingGrader;
use App\Services\TypingGrader;
use Illuminate\Support\Facades\DB;

final class SubmitAnswerHandler
{
    public function __construct(
        private MatchingGrader $matching,
        private OrderingGrader $ordering,
        private TypingGrader $typing,
    ) {}

    public function __invoke(SubmitAnswerCommand $c): array
    {
        return DB::transaction(function () use ($c) {
            // Verrou : deux envois simultanés pour la même tentative passent l'un après l'autre
            $attempt = Quiz_attempt::whereKey($c->attemptId)->lockForUpdate()->firstOrFail();
            $quiz    = Quizze::findOrFail($c->quizId);

            if ((int) $attempt->user_id !== $c->userId) {
                throw QuizAnswerException::notYourAttempt();
            }
            if ($attempt->status === 'completed') {
                throw QuizAnswerException::attemptFinished();
            }
            if ($quiz->type !== $c->type || (int) $quiz->lesson_id !== (int) $attempt->lesson_id) {
                throw QuizAnswerException::wrongQuestion();
            }
            // Une seule réponse par question : sinon on pourrait réessayer après avoir vu la solution
            if ($attempt->answers()->where('quiz_id', $quiz->id)->exists()) {
                throw QuizAnswerException::alreadyAnswered();
            }

            $graded = match ($c->type) {
                'matching' => $this->gradeMatching($quiz, $c->payload),
                'ordering' => $this->gradeOrdering($quiz, $c->payload),
                'typing'   => $this->gradeTyping($quiz, $c->payload),
                default    => throw QuizAnswerException::wrongQuestion(),
            };

            $attempt->answers()->create([
                'quiz_id'         => $quiz->id,
                'selected_answer' => json_encode($graded->selected, JSON_UNESCAPED_UNICODE),
                'is_correct'      => $graded->isCorrect,
                'points_earned'   => $graded->points,
                'answered_at'     => now(),
            ]);

            return $graded->result;
        });
    }

    private function gradeMatching(Quizze $quiz, array $pairs): GradedAnswer
    {
        $r = $this->matching->grade($quiz, $pairs);

        return new GradedAnswer($r, $r['chosen_texts'], $r['correct'] === $r['total'], $r['points_earned']);
    }

    private function gradeOrdering(Quizze $quiz, array $order): GradedAnswer
    {
        // Règle du domaine : il faut classer exactement tous les éléments de la question
        $expected = count($quiz->options);
        if (count($order) !== $expected) {
            throw QuizAnswerException::invalidAnswer("Il faut classer exactement {$expected} éléments.");
        }

        $r = $this->ordering->grade($quiz, $order);

        return new GradedAnswer($r, $r['chosen'], $r['correct'] === $r['total'], $r['points_earned']);
    }

    private function gradeTyping(Quizze $quiz, string $answer): GradedAnswer
    {
        $r = $this->typing->grade($quiz, $answer);

        // ici `correct` est déjà un booléen
        return new GradedAnswer($r, [$answer], $r['correct'], $r['points_earned']);
    }
}