<?php

use App\Http\Controllers\CourseController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\EnrollmentController;
use App\Http\Controllers\GoalController;
use App\Http\Controllers\LessonController;


use App\Http\Controllers\QuizAttemptAnswerController;
use App\Http\Controllers\QuizAttemptController;

use App\Http\Controllers\QuizImportController;
use App\Http\Controllers\QuizzeController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\GoalCategoryController;

use App\Http\Controllers\CitationController;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\QuizzeImageController;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::middleware('auth:sanctum')->group(function () {
    Route::get(
        '/notifications',
        fn(Request $request) =>
        $request->user()->unreadNotifications()->latest()->limit(20)->get()
    );

    Route::post('/notifications/{id}/read', function (Request $request, string $id) {
        $request->user()->notifications()->whereKey($id)->firstOrFail()->markAsRead();
        return response()->noContent();
    });
    
});
Route::post('/register', function (Request $request) {

    $validated = $request->validate([
        'name' => 'required|string|max:255',
        'email' => 'required|email|unique:users,email',
        'password' => 'required|min:6|confirmed',
    ]);

    $user = User::create([
        'name' => $validated['name'],
        'email' => $validated['email'],
        'password' => Hash::make($validated['password']),
        'role' => 'student'
    ]);

    return response()->json([
        'message' => 'Utilisateur créé',
        'user' => $user
    ]);
});
Route::post('/login', function (Request $request) {

    $credentials = $request->validate([
        'email' => 'required|email',
        'password' => 'required'
    ]);

    if (! Auth::attempt($credentials)) {

        return response()->json([
            'message' => 'Identifiants invalides'
        ], 401);
    }

    $user = Auth::user();

    $token = $user->createToken('api-token')->plainTextToken;

    return response()->json([
        'token' => $token,
        'user' => $user
    ]);
});
/**
 REFRACTORISER
 */

Route::get('/allUsers', [UserController::class, 'getAllUsers']);
Route::get('/allCourses', [CourseController::class, 'getAllCourses']);
Route::get('/allLessons', [LessonController::class, 'getAllLessons']);
Route::get('/allQuizzes', [QuizzeController::class, 'getAllQuizz']);
Route::apiResource('courses', CourseController::class);
Route::apiResource('lessons', LessonController::class);
Route::apiResource('citations', CitationController::class);
Route::get(
    '/cours/{course}/alllessons',
    [CourseController::class, 'showAllLessons']
);
Route::get(
    '/withlessons',
    [CourseController::class, 'avecLessons']
);
Route::get('/lescitations/{lesson}', [CitationController::class, 'lescitations']);
Route::get(
    '/lessons/{lesson}/allquizzes',
    [LessonController::class, 'showAllQuizzes']
);
Route::apiResource('quizzes', QuizzeController::class);
Route::get(
    '/attempts/{quiz_attempt}',
    [QuizAttemptController::class, 'show']
);

Route::middleware('auth:sanctum')->group(function () {
    Route::post(
        '/attempts/{attempt}/answers',
        [QuizAttemptAnswerController::class, 'save']
    );
    Route::post(
        '/lessons/{lesson}/attempts',
        [QuizAttemptController::class, 'start']
    );
    Route::post(
        '/attempts/{attempt}/finish',
        [QuizAttemptController::class, 'finish']
    );
});
Route::get(
    '/attempts/{attempt}/details',
    [QuizAttemptAnswerController::class, 'details']
);
Route::middleware('auth:sanctum')->group(function () {
    Route::get('/showgoals/{goal}', [GoalController::class, 'showGoal']);
    Route::apiResource('goals', GoalController::class)
        ->only(['index', 'store', 'show', 'update', 'destroy']);
    Route::get('/dashboard/goals', [GoalController::class, 'overview']);
    Route::get(
        '/cours/{course}/competence',
        [EnrollmentController::class, 'competence']
    );
    
    //Route::post('/goals/{goal}/update', [GoalController::class, 'update']);
});
//Route::apiResource('goals', GoalController::class)->only(['index', 'store', 'show', 'update', 'destroy']);
    Route::middleware('auth:sanctum')->get('/dashboard', DashboardController::class);

    Route::apiResource('enrollments', EnrollmentController::class);
    Route::get("evaluation/{user}", [EnrollmentController::class, 'evaluation']);
Route::get(
    '/enrollments/{course}/pourcentage',
    [EnrollmentController::class, 'pourcentage']
);
// routes/api.php, dans le groupe auth:sanctum : mêmes URL qu'avant
use App\Http\Controllers\QuizAnswerController;
Route::middleware('auth:sanctum')->group(function () {
Route::post('/quiz-attempts/{attempt}/quizzes/{quiz}/matching', [QuizAnswerController::class, 'matching']);
Route::post('/quiz-attempts/{attempt}/quizzes/{quiz}/ordering', [QuizAnswerController::class, 'ordering']);
Route::post('/quiz-attempts/{attempt}/quizzes/{quiz}/typing',   [QuizAnswerController::class, 'typing']);
Route::delete('/quizzes/{quizze}/images/{mediaId}', [QuizzeImageController::class, 'destroyOptionImage']);
Route::delete('/quizzes/{quizze}/question-image', [QuizzeImageController::class, 'destroyQuestionImage']);
Route::post(
    '/uploadjson',
    [QuizImportController::class, 'uploadJson']
);
Route::post(
    '/uploadjsonformatbd',
    [QuizImportController::class, 'uploadJsonFormatBD']
);
Route::middleware('auth:sanctum')->group(function () {
    Route::apiResource('goal-categories', GoalCategoryController::class)->only(['index', 'store', 'update', 'destroy']);
});
Route::post('/quizzes/{quizze}/images', [QuizzeImageController::class, 'store']);
Route::apiResource('users', UserController::class)->only(['index', 'store']);
});

//MEDIA PDF
Route::delete('/lessons/{lesson}/pdfs/{mediaId}', [LessonController::class, 'destroyPdf']);
Route::delete('/courses/{course}/pdfs/{mediaId}', [CourseController::class, 'destroyPdf']);
/**
 FIN REFRATORISER
 */
/**api */
Route::get('/lessons/{lesson}/quizzes/{position}', [QuizzeController::class, 'showByPosition']);

