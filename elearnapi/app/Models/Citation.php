<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Citation extends Model
{
    //
    protected $fillable = ['lesson_id', 'citation'];

    public function lesson(){
        return $this->belongsTo(Lesson::class);
    }

}
