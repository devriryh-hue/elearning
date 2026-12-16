<?php
// app/Application/Quizze/Commands/CreateQuizzeCommand.php
namespace App\Application\Quizze\Commands;

use Illuminate\Http\UploadedFile;
use App\Models\Quizze;

final readonly class DeleteQuizzeCommand
{
    public function __construct(
        public Quizze $Quizze
    ) {}
}