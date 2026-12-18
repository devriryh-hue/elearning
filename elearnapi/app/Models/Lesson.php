<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

use App\Models\Course;
use App\Models\Quizze;

use App\Models\Quiz_attempt;
use Illuminate\Database\Eloquent\Factories\HasFactory;

//pour media
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;
use Spatie\MediaLibrary\MediaCollections\Models\Media;
use Illuminate\Database\Eloquent\Casts\Attribute;

class Lesson extends Model implements HasMedia
{
    //
    use HasFactory;
    use InteractsWithMedia; //pour media
    
    protected $fillable = [
        'course_id',
        'title',
        'video_url',
        'duration',
        'position',
        'description'
    ];

    protected $appends = [
        'pdf_urls'
    ];
    /**
     MEDIA
     */
    /**
     * pour les médias
     */
    
    public function registerMediaCollections(): void
    {
        $mimes = ['application/pdf'];

        $this->addMediaCollection('pdfs')->acceptsMimeTypes($mimes);
    }
    public function getPdfUrlsAttribute(): array
    {
        return $this->getMedia('pdfs')
            ->mapWithKeys(fn ($m) => [$m->id => $m->getUrl()])
            ->all();
    }
    /**
     FIN MEDIA
     */
    public function course()
    {
        return $this->belongsTo(Course::class);
    }
    public function quizzes()
    {
        return $this->hasMany(Quizze::class);
    }
    public function quiz_attemps()
    {
        return $this->hasMany(Quiz_attempt::class);
    }
    public function citations()
    {
        return $this->hasMany(Citation::class);
    }
}
