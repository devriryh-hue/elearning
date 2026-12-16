<?php
// app/Application/Citation/Commands/CreateCitationCommand.php
namespace App\Application\Citation\Commands;

use Illuminate\Http\UploadedFile;
use App\Models\Citation;

final readonly class DeleteCitationCommand
{
    public function __construct(
        public Citation $Citation
    ) {}
}