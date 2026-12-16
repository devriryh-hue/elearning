<?php
// app/Services/TypingGrader.php
namespace App\Services;

use App\Models\Quizze;

class TypingGrader
{
    public function normalize(string $s): string
    {
        // apostrophes/guillemets typographiques et espace insécable -> équivalents simples
        $s = str_replace(["\u{2018}", "\u{2019}", "\u{201C}", "\u{201D}", "\u{00A0}"], ["'", "'", '"', '"', ' '], $s);

        $s = preg_replace('/\s+/u', ' ', trim($s)) ?? '';

        // "$ docker ps" -> "docker ps"
        return preg_replace('/^\$\s+/', '', $s) ?? $s;
    }

    public function grade(Quizze $quiz, string $typed): array
    {
        $accepted = collect($quiz->options)->map(fn ($a) => (string) $a)->filter()->values();
        $given    = $this->normalize($typed);

        $correct = $accepted->contains(fn ($a) => $this->normalize($a) === $given);

        return [
            'correct'       => $correct,
            'max_points'    => (int) $quiz->points,
            'points_earned' => $correct ? (int) $quiz->points : 0,
            'typed'         => $typed,
            'accepted'      => $accepted->all(),   // révélé seulement après la réponse
        ];
    }
}