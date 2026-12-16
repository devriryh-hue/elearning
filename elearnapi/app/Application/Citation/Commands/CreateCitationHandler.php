<?php
// app/Application/Citation/Commands/CreateCitationHandler.php
namespace App\Application\Citation\Commands;

use App\Models\Citation;
use Illuminate\Support\Facades\DB;

final class CreateCitationHandler
{
    public function __invoke(CreateCitationCommand $command): int
    {
        $citation = DB::transaction(function () use ($command) {
            $cit = Citation::create([
                'lesson_id'=>$command->lesson_id,
                'citation'=>$command->citation
            ]);
            return $cit;
        });
        return $citation;
    }
}