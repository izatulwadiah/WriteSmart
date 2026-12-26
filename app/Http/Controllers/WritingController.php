<?php

namespace App\Http\Controllers;

use App\Models\Writing;
use App\Services\GeminiService;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\ValidationException;
use Throwable;

class WritingController extends Controller
{
    private const WRITING_CATEGORIES = [
        'Lower Form' => ['Email', 'Guided Writing'],
        'Upper Form' => ['Email', 'Review', 'Article', 'Story', 'Report'],
    ];

    private function studentWritingContext(): array
    {
        $user = Auth::user();
        abort_unless($user && $user->role === 'student', 403);

        $level = $user->schoolClass?->form_level;

        if (!in_array($level, [1, 5], true)) {
            throw ValidationException::withMessages([
                'type' => 'Your class has not been assigned Form 1 or Form 5. Please contact your teacher.',
            ]);
        }

        $type = $level === 1 ? 'Lower Form' : 'Upper Form';

        return [$level, $type, self::WRITING_CATEGORIES[$type]];
    }

    public function create()
    {
        [$formLevel, $writingType, $categories] = $this->studentWritingContext();

        return view('writing.submit', [
            'formLevel' => $formLevel,
            'writingType' => $writingType,
            'writingCategories' => [$writingType => $categories],
        ]);
    }

    public function analyze(Request $request, GeminiService $geminiService): JsonResponse
    {
        [$formLevel, $writingType, $categories] = $this->studentWritingContext();

        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'type' => ['required', 'string'],
            'category' => ['required', 'string'],
            'question' => ['required', 'string', 'max:5000'],
            'writing_content' => ['required', 'string', 'min:10', 'max:10000'],
        ]);

        if ($validated['type'] !== $writingType) {
            throw ValidationException::withMessages([
                'type' => 'The selected form level does not match your class.',
            ]);
        }

        if (!in_array($validated['category'], $categories, true)) {
            throw ValidationException::withMessages([
                'category' => 'The selected writing category is not valid for your form level.',
            ]);
        }

        try {
            // AI analysis will continue to focus on language mechanics.
            $analysis = $geminiService->analyzeWriting(
                $validated['writing_content']
            );

            $request->session()->put('writing_draft', [
                'title' => $validated['title'],
                'type' => $writingType,
                'category' => $validated['category'],
                'question' => $validated['question'],
                'original_content' => $validated['writing_content'],
                'ai_analysis' => $analysis,
                'school_class_id' => Auth::user()->school_class_id,
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Writing analysed successfully.',
                'analysis' => $analysis,
                'redirect' => route('writing.result'),
            ]);

        } catch (Throwable $e) {
            Log::error('Gemini analysis failed', [
                'message' => $e->getMessage(),
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Unable to analyse writing. Please try again.',
            ], 500);
        }
    }

    public function result(Request $request)
    {
        $draft = $request->session()->get('writing_draft');

        if (!$draft) {
            return redirect()
                ->route('writing.create')
                ->with('error', 'Please analyse your writing first.');
        }

        return view('writing.result', [
            'draft' => $draft,
            'analysis' => $draft['ai_analysis'],
        ]);
    }

    public function store(Request $request)
    {
        $draft = $request->session()->get('writing_draft');

        if (!$draft) {
            if ($request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Your writing session has expired. Please analyse your writing again.',
                ], 409);
            }

            return redirect()
                ->route('writing.create')
                ->with('error', 'Your writing session has expired.');
        }

        [, $writingType, $categories] = $this->studentWritingContext();

        if (
            $draft['type'] !== $writingType ||
            !in_array($draft['category'], $categories, true) ||
            (isset($draft['school_class_id']) &&
                $draft['school_class_id'] != Auth::user()->school_class_id)
        ) {
            throw ValidationException::withMessages([
                'type' => 'Your class or form level has changed. Please analyse your writing again.',
            ]);
        }

        $validated = $request->validate([
            'final_content' => ['required', 'string', 'min:10', 'max:10000'],
        ]);

        $writing = Writing::create([
            'user_id' => Auth::id(),
            'title' => $draft['title'],
            'type' => $writingType,
            'category' => $draft['category'],
            'question' => $draft['question'],
            'original_content' => $draft['original_content'],
            'final_content' => $validated['final_content'],
            'ai_analysis' => $draft['ai_analysis'],
            'status' => 'submitted',
        ]);

        $request->session()->forget('writing_draft');

        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Your writing has been submitted successfully.',
                'writing_id' => $writing->id,
                'redirect' => route('writing.show', $writing),
            ]);
        }

        return redirect()
            ->route('writing.show', $writing)
            ->with('writing_submitted', true);
    }

    public function index()
    {
        $writings = Writing::where('user_id', Auth::id())
            ->with(['peerFeedbackAssignments.feedback'])
            ->latest()
            ->paginate(10);

        return view('writing.index', compact('writings'));
    }

    public function show(Writing $writing)
    {
        abort_unless($writing->user_id === Auth::id(), 403);

        return view('writing.show', compact('writing'));
    }

    public function destroy(Writing $writing)
    {
        abort_unless($writing->user_id === Auth::id(), 403);

        $writing->delete();

        return redirect()
            ->route('writing.index')
            ->with('success', 'Writing deleted successfully.');
    }
}
