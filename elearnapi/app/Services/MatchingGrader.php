<?php
// app/Services/MatchingGrader.php
namespace App\Services;

use App\Models\Quizze;

class MatchingGrader
{
    /** @param array<int|string, string> $submitted  idGauche => jetonDroite */
    public function grade(Quizze $quiz, array $submitted): array
    {
        $pairs = collect($quiz->options)->map(fn($p) => (array) $p)->values();
        $tokenToIndex = $pairs->keys()->mapWithKeys(fn($i) => [$quiz->matchingToken($i) => $i]);

        $details = [];
        $chosenTexts = [];
        /*foreach ($pairs as $i => $pair) {
            $token  = $submitted[$i] ?? null;
            $chosen = $token !== null ? $tokenToIndex->get($token) : null;

            // Comparaison sur le texte : deux paires avec la même réponse restent correctes
            $details[$i] = $chosen !== null && $pairs[$chosen]['right'] === $pair['right'];
        }*/
        foreach ($pairs as $i => $pair) {
            $token  = $submitted[$i] ?? null;
            $chosen = $token !== null ? $tokenToIndex->get($token) : null;

            $details[$i] = $chosen !== null && $pairs[$chosen]['right'] === $pair['right'];
            $chosenTexts[$pair['left']] = $chosen !== null ? $pairs[$chosen]['right'] : null;   // nouveau
        }

        $correct = count(array_filter($details));
        $total   = $pairs->count();

        return [
            'correct'       => $correct,
            'total'         => $total,
            'max_points'    => (int) $quiz->points,
            'points_earned' => $total ? (int) round($quiz->points * $correct / $total) : 0,
            'details'       => $details,
            'chosen_texts'  => $chosenTexts,
            // Révélée seulement après la réponse, pour apprendre de ses erreurs
            'solution'      => $pairs->map(fn($p, $i) => [
                'left_id' => $i,
                'left' => $p['left'],
                'right' => $p['right'],
            ])->all(),
        ];
    }
}
