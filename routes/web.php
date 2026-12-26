<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\WritingController;
use App\Http\Controllers\PeerFeedbackController;
use App\Http\Controllers\AnalyticsController;
use App\Http\Controllers\TeacherFeedbackController;
use App\Http\Controllers\TeacherDashboardController;
use App\Http\Controllers\TeacherClassAnalyticsController;

use App\Models\User;
use App\Models\Writing;
use App\Models\PeerFeedback;
use App\Models\SchoolClass;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Str;
use Laravel\Socialite\Facades\Socialite;

/*
|--------------------------------------------------------------------------
| Welcome & Dashboard
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return view('welcome');
});

// Shared post-login landing route
Route::get('/dashboard', function () {

    if (Auth::user()->role === 'teacher') {
        return redirect()->route('teacher.dashboard');
    }

    $writings = Writing::where('user_id', Auth::id());

    $totalSubmissions = (clone $writings)->count();

    $pendingSubmissions = (clone $writings)
        ->where(function ($query) {
            $query->where('status', '!=', 'reviewed')
                ->orWhereNull('status');
        })
        ->count();

    $recentWritings = (clone $writings)
        ->latest()
        ->take(5)
        ->get();

    $averageScore = null;

    $reviewsGiven = PeerFeedback::whereHas(
        'assignment',
        function ($query) {
            $query->where('reviewer_id', Auth::id());
        }
    )->count();

    return view('dashboard', compact(
        'totalSubmissions',
        'pendingSubmissions',
        'recentWritings',
        'averageScore',
        'reviewsGiven'
    ));

})->middleware(['auth', 'verified'])
  ->name('dashboard');

/*
|--------------------------------------------------------------------------
| Teacher Dashboard
|--------------------------------------------------------------------------
*/

Route::get('/teacher/dashboard', [
    TeacherDashboardController::class,
    'index'
])
    ->middleware(['auth', 'verified'])
    ->name('teacher.dashboard');

/*
|--------------------------------------------------------------------------
| Authenticated User Routes
|--------------------------------------------------------------------------
*/

Route::middleware('auth')->group(function () {

    /*
    |--------------------------------------------------------------------------
    | Profile Management
    |--------------------------------------------------------------------------
    */

    Route::get('/profile', [
        ProfileController::class,
        'edit'
    ])->name('profile.edit');

    Route::patch('/profile', [
        ProfileController::class,
        'update'
    ])->name('profile.update');

    Route::delete('/profile', [
        ProfileController::class,
        'destroy'
    ])->name('profile.destroy');

    Route::get('/profile/edit-info', function () {

        $classes = SchoolClass::orderBy('form_level')
            ->orderBy('code')
            ->get();

        return view('profile.edit-info', compact('classes'));

    })->name('profile.info.edit');

    /*
    |--------------------------------------------------------------------------
    | Writing Management
    |--------------------------------------------------------------------------
    */

    Route::get('/writing/submit', [
        WritingController::class,
        'create'
    ])->name('writing.create');

    Route::post('/writing/analyze', [
        WritingController::class,
        'analyze'
    ])->name('writing.analyze');

    Route::get('/writing/result', [
        WritingController::class,
        'result'
    ])->name('writing.result');

    Route::post('/writing/store', [
        WritingController::class,
        'store'
    ])->name('writing.store');

    Route::get('/writing/list', [
        WritingController::class,
        'index'
    ])->name('writing.index');

    Route::get('/writing/{writing}', [
        WritingController::class,
        'show'
    ])
        ->whereNumber('writing')
        ->name('writing.show');

    Route::delete('/writing/{writing}', [
        WritingController::class,
        'destroy'
    ])
        ->whereNumber('writing')
        ->name('writing.destroy');

    /*
    |--------------------------------------------------------------------------
    | Gemini AI Test Page
    |--------------------------------------------------------------------------
    */

    Route::get('/writing/test-ai', function () {
        return view('writing.test-ai');
    })->name('writing.test-ai');

    /*
    |--------------------------------------------------------------------------
    | Peer Feedback — Increment 3
    |--------------------------------------------------------------------------
    */

    Route::get('/feedback', [
        PeerFeedbackController::class,
        'index'
    ])->name('feedback.index');

    Route::get('/feedback/{assignment}/review', [
        PeerFeedbackController::class,
        'create'
    ])
        ->whereNumber('assignment')
        ->name('feedback.create');

    Route::post('/feedback/{assignment}', [
        PeerFeedbackController::class,
        'store'
    ])
        ->whereNumber('assignment')
        ->name('feedback.store');

    /*
    |--------------------------------------------------------------------------
    | Student Analytics — Increment 4
    |--------------------------------------------------------------------------
    */

    Route::get('/analytics', [
        AnalyticsController::class,
        'index'
    ])->name('analytics.index');

    /*
    |--------------------------------------------------------------------------
    | Teacher Monitor Feedback
    |--------------------------------------------------------------------------
    */

    Route::get('/teacher/feedback', [
        TeacherFeedbackController::class,
        'index'
    ])->name('teacher.feedback.index');

    Route::post('/teacher/feedback/{feedback}/review', [
        TeacherFeedbackController::class,
        'review'
    ])
        ->whereNumber('feedback')
        ->name('teacher.feedback.review');

    /*
    |--------------------------------------------------------------------------
    | Teacher Class Analytics
    |--------------------------------------------------------------------------
    */

    Route::get('/teacher/analytics', [
        TeacherClassAnalyticsController::class,
        'index'
    ])->name('teacher.analytics.index');

});

/*
|--------------------------------------------------------------------------
| Socialite Routes (Google & Facebook)
|--------------------------------------------------------------------------
*/

// Google Login
Route::get('/auth/google/redirect', function () {
    return Socialite::driver('google')->redirect();
})->name('auth.google');

Route::get('/auth/google/callback', function () {

    $googleUser = Socialite::driver('google')->user();

    $user = User::updateOrCreate([
        'email' => $googleUser->email,
    ], [
        'name' => $googleUser->name,
        'google_id' => $googleUser->id,
        'password' => bcrypt(Str::random(16)),
    ]);

    Auth::login($user);

    return redirect()->route('dashboard');
});

// Facebook Login
Route::get('/auth/facebook/redirect', function () {
    return Socialite::driver('facebook')->redirect();
})->name('auth.facebook');

Route::get('/auth/facebook/callback', function () {

    $facebookUser = Socialite::driver('facebook')->user();

    $user = User::updateOrCreate([
        'email' => $facebookUser->email,
    ], [
        'name' => $facebookUser->name,
        'facebook_id' => $facebookUser->id,
        'password' => bcrypt(Str::random(16)),
    ]);

    Auth::login($user);

    return redirect()->route('dashboard');
});

/*
|--------------------------------------------------------------------------
| Authentication Routes
|--------------------------------------------------------------------------
*/

require __DIR__.'/auth.php';