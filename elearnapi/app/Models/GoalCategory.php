<?php
// app/Models/GoalCategory.php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GoalCategory extends Model
{
    public const DEFAULTS = [
        ['name' => 'Professionnel', 'color' => '#2f80ed'],
        ['name' => 'Vie',           'color' => '#27ae60'],
        ['name' => 'Langues',       'color' => '#f2994a'],
    ];

    protected $fillable = ['user_id', 'name', 'color'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function goals()
    {
        return $this->hasMany(Goal::class, 'goal_category_id');
    }

    public static function seedDefaultsFor(User $user): void
    {
        foreach (self::DEFAULTS as $d) {
            $user->goalCategories()->firstOrCreate(['name' => $d['name']], ['color' => $d['color']]);
        }
    }
}