<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

use App\Models\Lesson;
use App\Models\Quiz_answer;
use Illuminate\Database\Eloquent\Factories\HasFactory;

//MEDIA
use Illuminate\Support\Str;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;
use Spatie\MediaLibrary\MediaCollections\Models\Media;


class Quizze extends Model implements HasMedia  
{
    //
    use HasFactory;
    use InteractsWithMedia; //pour media
    protected $fillable = [
        'lesson_id',
        'question',
        'type',
        'points',
        'position',
        'next_position',
        'options',
        'note'
    ];
    protected $casts = [
        'options' => 'array',
    ];
    protected $appends = ['question_image_url', 'option_image_urls'];
    public function quiz_answers()
    {
        return $this->hasMany(Quiz_answer::class, 'quiz_id');
    }
    public function lesson()
    {
        return $this->belongsTo(Lesson::class, 'lesson_id');
    }
    // Jeton opaque : le navigateur ne peut pas déduire quelle paire correspond
    public function matchingToken(int $index): string
    {
        return substr(hash_hmac('sha256', $this->id . ':' . $index, config('app.key')), 0, 16);
    }

    // Ce qu'on envoie au front : pas de solution
    public function matchingPayload(): array
    {
        $pairs = collect($this->options)->map(fn($p) => (array) $p)->values();

        return [
            'id'       => $this->id,
            'type'     => 'matching',
            'question' => $this->question,
            'points'   => $this->points,
            'lefts'    => $pairs->map(fn($p, $i) => ['id' => $i, 'text' => $p['left']])->all(),
            'rights'   => $pairs->map(fn($p, $i) => ['id' => $this->matchingToken($i), 'text' => $p['right']])
                ->shuffle()->values()->all(),
        ];
    }
    public function orderingToken(int $index): string
{
    return substr(hash_hmac('sha256', 'o:'.$this->id.':'.$index, config('app.key')), 0, 16);
}

public function orderingPayload(): array
{
    $items = collect($this->options)
        ->map(fn ($text, $i) => ['id' => $this->orderingToken($i), 'text' => $text])
        ->values();

    $shuffled = $items->shuffle()->values();

    // évite de présenter l'ordre déjà correct
    for ($try = 0; $try < 5 && $shuffled->pluck('id')->all() === $items->pluck('id')->all(); $try++) {
        $shuffled = $items->shuffle()->values();
    }

    return [
        'id'       => $this->id,
        'type'     => 'ordering',
        'question' => $this->question,
        'points'   => $this->points,
        'items'    => $shuffled->all(),
    ];
}

private function navFields(): array
{
    return [
        'position'      => $this->position,
        'next_position' => $this->next_position,
        'lesson_id'     => $this->lesson_id,
    ];
}

// À renvoyer par getQuizByLesson : le modèle lui-même pour une question simple
public function playerPayload(): array|self
{
    return match ($this->type) {
        'matching' => $this->matchingPayload() + $this->navFields(),
        'ordering' => $this->orderingPayload() + $this->navFields(),
        'typing'   => $this->typingPayload() + $this->navFields(),   // nouveau
        default    => $this,
    };
}
public function typingPayload(): array
{
    return [
        'id'       => $this->id,
        'type'     => 'typing',
        'question' => $this->question,
        'points'   => $this->points,
    ];
}


    public function registerMediaCollections(): void
    {
        $mimes = ['image/jpeg', 'image/png', 'image/webp'];

        $this->addMediaCollection('question_image')->singleFile()->acceptsMimeTypes($mimes);
        $this->addMediaCollection('option_images')->acceptsMimeTypes($mimes);
    }

    // URL de l'image de la question (ou null)
    public function getQuestionImageUrlAttribute(): ?string
    {
        return $this->getFirstMediaUrl('question_image') ?: null;
    }

    // Table « id de l'image → URL » pour les options
    public function getOptionImageUrlsAttribute(): array
    {
        return $this->getMedia('option_images')
            ->mapWithKeys(fn ($m) => [$m->id => $m->getUrl()])
            ->all();
    }

}
