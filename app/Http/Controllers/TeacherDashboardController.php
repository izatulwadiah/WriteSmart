<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\PeerFeedback;
use Illuminate\Support\Facades\Auth;

class TeacherDashboardController extends Controller
{
    /**
     * Display Teacher Dashboard.
     */
    public function index()
    {
        // Only teachers can access this page
        abort_unless(
            Auth::check() && Auth::user()->role === 'teacher',
            403
        );

        /*
        |--------------------------------------------------------------------------
        | 1. Total Students
        |--------------------------------------------------------------------------
        */

        $totalStudents = User::where('role', 'student')->count();

        /*
        |--------------------------------------------------------------------------
        | 2. Feedback Statistics
        |--------------------------------------------------------------------------
        */

        $totalFeedback = PeerFeedback::count();

        $pendingReview = PeerFeedback::whereNull(
            'teacher_reviewed_at'
        )->count();

        $reviewedCount = PeerFeedback::whereNotNull(
            'teacher_reviewed_at'
        )->count();

        /*
        |--------------------------------------------------------------------------
        | 3. Reviewed Percentage
        |--------------------------------------------------------------------------
        */

        $reviewedPercentage = $totalFeedback > 0
            ? round(($reviewedCount / $totalFeedback) * 100)
            : 0;

        /*
        |--------------------------------------------------------------------------
        | 4. Recent Peer Feedback
        |--------------------------------------------------------------------------
        */

        $recentFeedbacks = PeerFeedback::with([
            'assignment.reviewer',
            'assignment.writing.user',
        ])
            ->orderByRaw(
                'CASE WHEN teacher_reviewed_at IS NULL THEN 0 ELSE 1 END'
            )
            ->latest()
            ->take(5)
            ->get();

        /*
        |--------------------------------------------------------------------------
        | 5. Return Teacher Dashboard
        |--------------------------------------------------------------------------
        */

        return view('teacher.dashboard', compact(
            'totalStudents',
            'totalFeedback',
            'pendingReview',
            'reviewedCount',
            'reviewedPercentage',
            'recentFeedbacks'
        ));
    }
}
