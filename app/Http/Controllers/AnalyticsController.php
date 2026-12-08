<?php

namespace App\Http\Controllers;

use App\Models\Writing;
use App\Models\PeerFeedback;
use Illuminate\Support\Facades\Auth;

class AnalyticsController extends Controller
{
    public function index()
    {
        $userId = Auth::id();

        /*
        |--------------------------------------------------------------------------
        | 1. Get Peer Feedback Received
        |--------------------------------------------------------------------------
        */

        $feedbacks = PeerFeedback::whereHas(
            'assignment.writing',
            function ($query) use ($userId) {
                $query->where('user_id', $userId);
            }
        )
        ->with('assignment.writing')
        ->get();

        /*
        |--------------------------------------------------------------------------
        | 2. Average Peer Feedback Scores
        |--------------------------------------------------------------------------
        */

        $ideaAverage = $feedbacks->avg('idea_score');
        $clarityAverage = $feedbacks->avg('clarity_score');
        $organisationAverage = $feedbacks->avg('organisation_score');

        $averagePeerScore = $feedbacks->isNotEmpty()
            ? round(
                (
                    $ideaAverage +
                    $clarityAverage +
                    $organisationAverage
                ) / 3,
                1
            )
            : null;

        /*
        |--------------------------------------------------------------------------
        | 3. Writing Improvement
        |--------------------------------------------------------------------------
        */

        $writingScores = $feedbacks
            ->groupBy(function ($feedback) {
                return $feedback->assignment->writing_id;
            })
            ->map(function ($items) {

                $score = $items->avg(function ($feedback) {
                    return (
                        $feedback->idea_score +
                        $feedback->clarity_score +
                        $feedback->organisation_score
                    ) / 3;
                });

                return [
                    'score' => $score,
                    'date' => $items->first()
                        ->assignment
                        ->writing
                        ->created_at,
                ];
            })
            ->sortBy('date')
            ->values();

        $writingImprovement = null;

        if ($writingScores->count() >= 2) {
            $firstScore = $writingScores->first()['score'];
            $latestScore = $writingScores->last()['score'];

            $writingImprovement = round(
                $latestScore - $firstScore,
                1
            );
        }

        /*
        |--------------------------------------------------------------------------
        | 4. Saved Gemini AI Writing Insights
        |--------------------------------------------------------------------------
        */

        $writings = Writing::where('user_id', $userId)
            ->whereNotNull('ai_analysis')
            ->get();

        $grammarCount = 0;
        $vocabularyCount = 0;
        $sentenceStructureCount = 0;

        foreach ($writings as $writing) {

            $analysis = $writing->ai_analysis;

            // Supports JSON stored as string or array
            if (is_string($analysis)) {
                $analysis = json_decode($analysis, true);
            }

            if (!is_array($analysis)) {
                continue;
            }

            $grammarCorrections = $analysis['grammar_corrections'] ?? [];
            $vocabularySuggestions = $analysis['vocabulary_suggestions'] ?? [];
            $sentenceSuggestions = $analysis['sentence_structure_suggestions'] ?? [];

            $grammarCount += isset($analysis['grammar_count'])
                ? (int) $analysis['grammar_count']
                : (is_array($grammarCorrections)
                    ? count($grammarCorrections)
                    : 0);

            $vocabularyCount += is_array($vocabularySuggestions)
                ? count($vocabularySuggestions)
                : 0;

            $sentenceStructureCount += is_array($sentenceSuggestions)
                ? count($sentenceSuggestions)
                : 0;
        }

        /*
        |--------------------------------------------------------------------------
        | 5. Random Motivational Quotes
        |--------------------------------------------------------------------------
        */

        $quotes = [
            "Every great writer started with a single sentence. Keep going!",
            "Mistakes are proof that you are learning. Keep improving!",
            "Your ideas matter. Keep writing and let your voice shine!",
            "Progress takes practice. You are doing better than yesterday!",
            "One paragraph at a time, you are becoming a stronger writer!",
            "Believe in your words. Every effort brings you closer to your goals!",
        ];

        $randomQuote = $quotes[array_rand($quotes)];

        /*
        |--------------------------------------------------------------------------
        | 6. Return Analytics Page
        |--------------------------------------------------------------------------
        */

        return view('analytics.index', compact(
            'averagePeerScore',
            'writingImprovement',
            'ideaAverage',
            'clarityAverage',
            'organisationAverage',
            'grammarCount',
            'vocabularyCount',
            'sentenceStructureCount',
            'randomQuote'
        ));
    }
}
