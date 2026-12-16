<?php
// app/Application/Course/Commands/CreateCourseCommand.php
namespace App\Application\User\Commands;

use Illuminate\Http\UploadedFile;

final readonly class CreateUserCommand
{
    public function __construct(
        public string $name,
        public string $email,
        public string $password,
        public string $role = 'professor',
        public ?UploadedFile $avatar = null,
    ) {}
}