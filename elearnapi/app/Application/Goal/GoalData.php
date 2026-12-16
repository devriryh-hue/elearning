<?php
// app/Application/Goal/GoalData.php
namespace App\Application\Goal;

final readonly class GoalData
{
    public function __construct(
        public string $title,
        public ?string $description,
        public ?string $deadline,
        public ?int $categoryId,
        public int $refreshDays,
        public array $courses,
    ) {}
}