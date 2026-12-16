<?php
// app/Application/Citation/Commands/CreateCitationCommand.php
namespace App\Application\Citation\Commands;

//use Illuminate\Http\UploadedFile;
use App\Models\Citation;

final readonly class UpdateCitationCommand
{
    public function __construct(
        public Citation $cit,
        public int $lesson_id,
        public string $citation
    ) {}
}