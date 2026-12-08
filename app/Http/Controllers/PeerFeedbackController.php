<?php

namespace App\Http\Controllers;

use App\Models\PeerFeedback;
use App\Models\PeerFeedbackAssignment;
use App\Models\Writing;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class PeerFeedbackController extends Controller
{
    // Display review tasks assigned to student
    public function index()
    {
        abort_unless(Auth::user()->role === 'student', 403);

        $this->assignPendingWritings();

        $assignments = PeerFeedbackAssignment::with([
            'writing.user.schoolClass',
            'feedback',
        ])
            ->where('reviewer_id', Auth::id())
            ->latest()
            ->paginate(10);

        return view('feedback.index', compact('assignments'));
    }

    // Automatically assign writings to students of the same form
    private function assignPendingWritings(): void
    {
        DB::transaction(function () {

            $writings = Writing::query()
                ->where('status', 'submitted')
                ->whereDoesntHave('peerFeedbackAssignments')
                ->with('user.schoolClass')
                ->orderBy('id')
                ->lockForUpdate()
                ->get();

            foreach ($writings as $writing) {

                $writer = $writing->user;

                if (!$writer || $writer->role !== 'student') {
                    continue;
                }

                $writerClass = $writer->schoolClass;
                $formLevel = $writerClass?->form_level;

                if (!in_array($formLevel, [1, 5], true)) {
                    continue;
                }

                // Only assign to students of the same form,
                // preferably from a different class.
                $reviewerQuery = User::query()
                    ->where('role', 'student')
                    ->where('id', '!=', $writer->id)
                    ->whereHas('schoolClass', function ($query) use ($formLevel, $writerClass) {
                        $query->where('form_level', $formLevel)
                            ->where('id', '!=', $writerClass->id);
                    })
                    ->withCount('peerFeedbackAssignments')
                    ->orderBy('peer_feedback_assignments_count')
                    ->orderBy('id');

                $reviewer = $reviewerQuery->first();

                if (!$reviewer) {
                    // Fallback: same form, including same class,
                    // but never the original writer.
                    $reviewer = User::query()
                        ->where('role', 'student')
                        ->where('id', '!=', $writer->id)
                        ->whereHas('schoolClass', function ($query) use ($formLevel) {
                            $query->where('form_level', $formLevel);
                        })
                        ->withCount('peerFeedbackAssignments')
                        ->orderBy('peer_feedback_assignments_count')
                        ->orderBy('id')
                        ->first();
                }

                if (!$reviewer) {
                    continue;
                }

                PeerFeedbackAssignment::firstOrCreate(
                    [
                        'writing_id' => $writing->id,
                        'reviewer_id' => $reviewer->id,
                    ],
                    [
                        'status' => 'pending',
                    ]
                );
            }
        });
    }

    // Display feedback form
    public function create(PeerFeedbackAssignment $assignment)
    {
        abort_unless(Auth::user()->role === 'student', 403);

        abort_unless(
            $assignment->reviewer_id === Auth::id(),
            403
        );

        abort_if(
            $assignment->feedback()->exists(),
            403,
            'Feedback already submitted.'
        );

        $assignment->load('writing.user.schoolClass');

        return view('feedback.create', compact('assignment'));
    }

    // Save peer feedback
    public function store(
        Request $request,
        PeerFeedbackAssignment $assignment
    ) {
        abort_unless(Auth::user()->role === 'student', 403);

        abort_unless(
            $assignment->reviewer_id === Auth::id(),
            403
        );

        $validated = $request->validate([
            'idea_score' => 'required|integer|between:1,10',
            'idea_comment' => 'required|string|max:5000',
            'idea_suggestion' => 'required|string|max:5000',

            'clarity_score' => 'required|integer|between:1,10',
            'clarity_comment' => 'required|string|max:5000',
            'clarity_suggestion' => 'required|string|max:5000',

            'organisation_score' => 'required|integer|between:1,10',
            'organisation_comment' => 'required|string|max:5000',
            'organisation_suggestion' => 'required|string|max:5000',
        ]);

        DB::transaction(function () use ($assignment, $validated) {

            $assignment = PeerFeedbackAssignment::query()
                ->lockForUpdate()
                ->findOrFail($assignment->id);

            abort_unless(
                $assignment->reviewer_id === Auth::id(),
                403
            );

            abort_if(
                $assignment->feedback()->exists(),
                409,
                'Feedback already submitted.'
            );

            PeerFeedback::create([
                'assignment_id' => $assignment->id,
                ...$validated,
            ]);

            $assignment->update([
                'status' => 'submitted',
            ]);
        });

        return redirect()
            ->route('feedback.index')
            ->with(
                'success',
                'Peer feedback submitted successfully!'
            );
    }
}
