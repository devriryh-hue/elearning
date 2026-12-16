<?php
// app/Services/OrderingGrader.php
namespace App\Services;

use App\Models\Quizze;

class OrderingGrader
{
    /** @param string[] $submitted jetons dans l'ordre choisi par l'utilisateur */
    public function grade(Quizze $quiz, array $submitted): array
    {
        $items = collect($quiz->options)->map(fn ($t) => (string) $t)->values();
        $tokenToIndex = $items->keys()->mapWithKeys(fn ($i) => [$quiz->orderingToken($i) => $i]);

        $details = [];
        $chosen  = [];

        foreach ($items as $pos => $text) {
            $idx = isset($submitted[$pos]) ? $tokenToIndex->get($submitted[$pos]) : null;
            $chosenText = $idx !== null ? $items[$idx] : null;

            $chosen[]       = $chosenText;
            $details[$pos]  = $chosenText === $text;   // comparaison sur le texte
        }

        $correct = count(array_filter($details));
        $total   = $items->count();

        return [
            'correct'       => $correct,
            'total'         => $total,
            'max_points'    => (int) $quiz->points,
            'points_earned' => $total ? (int) round($quiz->points * $correct / $total) : 0,
            'details'       => $details,                 // par position : bien placé ou non
            'chosen'        => $chosen,
            'solution'      => $items->all(),            // révélée après la réponse
        ];
    }
}