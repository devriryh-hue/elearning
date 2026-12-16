<?php
// app/Application/Quiz/QuizImportFormat.php
namespace App\Application\Quiz;

enum QuizImportFormat: string
{
    case Choices = 'choices';
    case Options = 'options';
}