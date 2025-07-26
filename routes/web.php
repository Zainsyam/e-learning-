<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\{
    AuthController,
    DashboardController,
    ProfileController,
    UserController,
    ClassController,
    MaterialController,
    AssignmentController,
    QuizController,
    StudentController,
    TeacherController,
    DiscussionController,
    BadgeController
};

// Redirect root
Route::get('/', fn () => auth()->check()
    ? redirect()->route('dashboard.index')
    : redirect()->route('login')
)->name('home');

// Guest-only routes
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'login'])->name('login');
    Route::post('/login', [AuthController::class, 'cekLogin'])->name('login.store');
});

// Authenticated routes
Route::middleware('auth')->group(function () {

    // Logout
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // Dashboard
    Route::get('/dashboard', DashboardController::class)->name('dashboard.index');

    // Profile
    Route::prefix('profile')->name('profile.')->group(function () {
        Route::get('/show', [ProfileController::class, 'index'])->name('show');
        Route::get('/editdata', [ProfileController::class, 'editdata'])->name('editdata');
        Route::post('/editdata', [ProfileController::class, 'storeEditData'])->name('editdata.update');
        Route::get('/editfoto', [ProfileController::class, 'editfoto'])->name('editfoto');
        Route::post('/editfoto', [ProfileController::class, 'storeEditFoto'])->name('editfoto.update');
    });

    // User Management
    Route::resource('user', UserController::class);

    // Teacher & Student Management
    Route::resource('teachers', TeacherController::class)->except(['show']);
    Route::resource('students', StudentController::class)->except(['show']);

    // Kelas
    Route::resource('classes', ClassController::class);
    Route::post('classes/{class}/join', [ClassController::class, 'join'])->name('classes.join');
    Route::get('classes-with-materials', [MaterialController::class, 'allClassesWithMaterials'])->name('classes.all');

    // Tambahan Assignment di luar resource
    Route::get('assignments/{assignment}/submissions/{submission}', [AssignmentController::class, 'showSubmission'])
        ->name('classes.assignments.show-submission');

    Route::get('classes/{class}/assignments/create-group', [AssignmentController::class, 'createGroupAssignment'])
        ->name('classes.assignments.create-group');

    Route::post('assignments/{assignment}/submissions/{submission}/grade', [AssignmentController::class, 'gradeSubmission'])
        ->name('classes.assignments.grade-submission');

    Route::get('classes/{class}/assignments/{assignment}/submit-group', [AssignmentController::class, 'submitGroupAssignment'])
        ->name('classes.assignments.submit-group');

    Route::post('classes/{class}/assignments/{assignment}/submit-group', [AssignmentController::class, 'storeGroupSubmission'])
        ->name('classes.assignments.store-group-submission');

    // Nested route: classes > materials, assignments, quizzes, discussions
    Route::prefix('classes/{class}')->group(function () {
        // Materials
        Route::resource('materials', MaterialController::class)->except(['edit', 'update'])->names('classes.materials');

        // Assignments
        Route::resource('assignments', AssignmentController::class)->except(['edit', 'update'])->names('classes.assignments');
        Route::get('assignments/{assignment}/submit', [AssignmentController::class, 'submit'])->name('classes.assignments.submit');
        Route::post('assignments/{assignment}/submit', [AssignmentController::class, 'storeSubmission'])->name('classes.assignments.store-submission');

        // Quizzes
        Route::get('quizzes/create', [QuizController::class, 'create'])->name('classes.quizzes.create');
        Route::post('quizzes', [QuizController::class, 'store'])->name('classes.quizzes.store');
        Route::get('assignments/{assignment}/quiz', [QuizController::class, 'show'])->name('classes.quizzes.show');
        Route::post('assignments/{assignment}/quiz', [QuizController::class, 'submit'])->name('classes.quizzes.submit');

        // Discussions
        Route::resource('discussions', DiscussionController::class)->names('classes.discussions');
        Route::post('discussions/{discussion}/reply', [DiscussionController::class, 'reply'])->name('classes.discussions.reply');
        Route::delete('discussions/{discussion}/replies/{reply}', [DiscussionController::class, 'destroyReply'])->name('classes.discussions.replies.destroy');
    });

    // Class Stats & Leaderboards
    Route::get('classes/{class}/points', [StudentController::class, 'showPoints'])->name('classes.points.show');
    Route::get('classes/{class}/badges', [StudentController::class, 'showBadges'])->name('classes.badges.show');
    Route::get('classes/{class}/leaderboard', [StudentController::class, 'showLeaderboard'])->name('classes.leaderboard.show');

    // Badge routes
    Route::resource('badges', BadgeController::class);
    Route::get('badges/{badge}/award', [BadgeController::class, 'awardForm'])->name('badges.award-form');
    Route::post('badges/{badge}/award', [BadgeController::class, 'award'])->name('badges.award');
    Route::post('badges/{badge}/revoke', [BadgeController::class, 'revoke'])->name('badges.revoke');
});
