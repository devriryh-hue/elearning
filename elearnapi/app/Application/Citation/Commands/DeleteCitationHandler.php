<?php
// app/Application/Citation/Commands/CreateCitationHandler.php
namespace App\Application\Citation\Commands;

use App\Models\Citation;
use Illuminate\Support\Facades\DB;

final class UpdateCitationHandler
{
    public function __invoke(DeleteCitationCommand $command): void
    {
        return DB::transaction(function () use ($command) {
            $citation = $command->citation;
            $citation->delete();
            return ;
        });
    }
}