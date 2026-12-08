<?php

namespace App\Http\Controllers;

use App\Models\SchoolClass;
use App\Models\User;
use App\Models\Writing;
use Illuminate\Support\Facades\Auth;

class TeacherClassAnalyticsController extends Controller
{
    /**
     * Display class analytics for teachers.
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
        | 1. Get Six Classes and Student Statistics
        |--------------------------------------------------------------------------
        */

        $classes = SchoolClass::whereIn('code', [
            'UM', 'UKM', 'UUM',
            'USM', 'UMS', 'UiTM'
        ])
        ->withCount([
            'students as total_students',

            // Active = submitted at least one writing
            'students as active_students' => function ($query) {
                $query->whereHas('writings');
            },
        ])
        ->orderBy('id')
        ->get();

        /*
        |--------------------------------------------------------------------------
        | 2. Overall Statistics
        |--------------------------------------------------------------------------
        */

        $totalClasses = $classes->count();

        $totalStudents = $classes->sum('total_students');

        $activeStudents = $classes->sum('active_students');

        /*
        |--------------------------------------------------------------------------
        | 3. Most Active Class
        |--------------------------------------------------------------------------
        */

        $mostActiveClass = $classes
            ->sortByDesc('active_students')
            ->first();

        if (
            $mostActiveClass &&
            $mostActiveClass->active_students == 0
        ) {
            $mostActiveClass = null;
        }

        /*
        |--------------------------------------------------------------------------
        | 4. Active Students List
        |--------------------------------------------------------------------------
        */

        $activeStudentsList = User::query()
            ->where('role', 'student')
            ->whereIn(
                'school_class_id',
                $classes->pluck('id')
            )
            ->whereHas('writings')
            ->with('schoolClass')
            ->withCount('writings')
            ->orderByDesc('writings_count')
            ->take(10)
            ->get();

        /*
        |--------------------------------------------------------------------------
        | 5. Bar Chart Data
        |--------------------------------------------------------------------------
        */

        $chartLabels = $classes->pluck('code')->values();

        $chartTotalStudents = $classes
            ->pluck('total_students')
            ->values();

        $chartActiveStudents = $classes
            ->pluck('active_students')
            ->values();

        /*
        |--------------------------------------------------------------------------
        | 6. Return Analytics Page
        |--------------------------------------------------------------------------
        */

        return view('teacher.analytics.index', compact(
            'classes',
            'totalClasses',
            'totalStudents',
            'activeStudents',
            'mostActiveClass',
            'activeStudentsList',
            'chartLabels',
            'chartTotalStudents',
            'chartActiveStudents'
        ));
    }
}
