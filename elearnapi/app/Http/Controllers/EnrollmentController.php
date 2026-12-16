<?php

namespace App\Http\Controllers;

use App\Application\Bus\CommandBus;
use App\Application\Bus\QueryBus;
use App\Application\Enrollment\Commands\SyncEnrollmentProgressCommand;
use App\Application\Enrollment\Queries\GetCoursePercentQuery;
use App\Application\Enrollment\Queries\GetEnrollmentQuery;
use App\Application\Enrollment\Queries\GetUserEvaluationQuery;
use App\Models\Course;
use App\Models\User;
use Illuminate\Http\Request;

class EnrollmentController extends Controller
{
    public function __construct(private CommandBus $commands, private QueryBus $queries) {}

    public function competence(Request $request, Course $course)
    {
        $userId = $request->user()->id;

        $this->commands->dispatch(new SyncEnrollmentProgressCommand($userId, $course->id));

        return response()->json($this->queries->ask(new GetEnrollmentQuery($userId, $course->id)));
    }

    public function pourcentage(Course $course)
    {
        return response()->json($this->queries->ask(new GetCoursePercentQuery($course->id)));
    }

    public function evaluation(Request $request, User $user)
    {
        abort_unless(
            (int) $request->user()->id === (int) $user->id,
            403,
            'Tu ne peux consulter que tes propres résultats.'
        );

        return response()->json($this->queries->ask(new GetUserEvaluationQuery($user->id)));
    }
}