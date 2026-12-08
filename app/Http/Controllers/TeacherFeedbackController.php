<?php

namespace App\Http\Controllers;

use App\Models\PeerFeedback;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class TeacherFeedbackController extends Controller
{
    /**
     * Display all submitted peer feedback.
     */
    public function index(Request $request)
    {
        abort_unless(Auth::user()->role === 'teacher', 403);

        $filter = $request->query('filter', 'all');

        if (!in_array($filter, ['all', 'pending', 'reviewed'], true)) {
            $filter = 'all';
        }

        $query = PeerFeedback::with([
            'assignment.reviewer',
            'assignment.writing.user',
        ]);

        if ($filter === 'pending') {
            $query->whereNull('teacher_reviewed_at');
        }

        if ($filter === 'reviewed') {
            $query->whereNotNull('teacher_reviewed_at');
        }

        $feedbacks = $query->latest()->paginate(10)->withQueryString();

        return view('teacher.feedback.index', compact(
            'feedbacks',
            'filter'
        ));
    }

    /**
     * Save teacher validation for one peer feedback.
     */
    public function review(Request $request, PeerFeedback $feedback)
    {
        abort_unless(Auth::user()->role === 'teacher', 403);

        $validated = $request->validate([
            'teacher_rating' => ['required', 'integer', 'between:1,5'],
            'teacher_guidance' => ['nullable', 'string', 'max:2000'],
        ]);

        $feedback->update([
            'teacher_rating' => $validated['teacher_rating'],
            'teacher_guidance' => $validated['teacher_guidance'] ?? null,
            'teacher_reviewed_at' => now(),
        ]);

        return redirect()
            ->route('teacher.feedback.index', [
                'filter' => $request->input('filter', 'all'),
            ])
            ->with('success', 'Feedback marked as reviewed successfully.');
    }
}
