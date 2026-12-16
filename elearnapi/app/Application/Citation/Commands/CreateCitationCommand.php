<?php
// app/Application/Citation/Commands/CreateCitationCommand.php
namespace App\Application\Citation\Commands;

use Illuminate\Http\UploadedFile;

final readonly class CreateCitationCommand
{
    public function __construct(
        public int $lesson_id,
        public string $citation
    ) {}
}