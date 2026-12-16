<?php
// app/Models/Goal.php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Goal extends Model
{
    protected $fillable = ['user_id', 'title', 'description', 'deadline', 'refresh_days', 'status', 'completed_at', 'goal_category_id'];

    protected $casts = [
        'deadline'     => 'date',
        'refresh_days' => 'integer',
        'completed_at' => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function courses()
    {
        return $this->belongsToMany(Course::class)
            ->withPivot(['required_attempts', 'target_percent', 'weight'])
            ->withTimestamps();
    }
    public function category()
    {
        return $this->belongsTo(GoalCategory::class, 'goal_category_id');
    }
    public function daysLeft(): ?int
    {
        return $this->deadline
            ? (int) now()->startOfDay()->diffInDays($this->deadline, false)
            : null;
    }

    public function syncCourses(array $courses): void
    {
        $this->courses()->sync(
            collect($courses)->mapWithKeys(fn($c) => [
                $c['course_id'] => [
                    'required_attempts' => $c['required_attempts'],
                    'target_percent'    => $c['target_percent'],
                    'weight'            => $c['weight'],
                ],
            ])->all()
        );
    }
}
