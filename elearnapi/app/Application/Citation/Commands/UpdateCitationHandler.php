<?php
// app/Application/Citation/Commands/CreateCitationHandler.php
namespace App\Application\Citation\Commands;

use App\Models\Citation;
use Illuminate\Support\Facades\DB;

final class UpdateCitationHandler
{
    public function __invoke(UpdateCitationCommand $command): Citation
    {
        return DB::transaction(function () use ($command) {
            $citation = $command->cit;
            $citation->update([
                'lesson_id'  => $command->lesson_id,
                'citation' => $command->citation,
            ]);

            return $citation;
        });
    }
}