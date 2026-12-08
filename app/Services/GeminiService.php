<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Exception;

class GeminiService
{
    protected string $apiKey;
    protected string $model;

    public function __construct()
    {
        $this->apiKey = config('services.gemini.key');
        $this->model = config('services.gemini.model', 'gemini-3.5-flash-lite');
    }

    /**
     * Analyse a student's English writing.
     */
    public function analyzeWriting(string $writing): array
    {
        if (empty($this->apiKey)) {
            throw new Exception('Gemini API key is not configured.');
        }

        $prompt = <<<PROMPT
You are an English writing assistant for Malaysian secondary school students.

Analyse the student's writing below.

Your job is to:
1. Identify grammar errors.
2. Identify vocabulary that can be improved.
3. Identify sentence structure problems.
4. Produce a corrected version of the writing.

Do not change the student's main ideas.
Do not add unnecessary new information.
Keep the corrected writing appropriate for a secondary school student.

Return ONLY valid JSON using exactly this structure:

{
    "grammar_count": 0,
    "grammar_corrections": [
        {
            "original": "incorrect text",
            "correction": "corrected text",
            "explanation": "short explanation"
        }
    ],
    "vocabulary_suggestions": [
        {
            "original": "original word",
            "suggestion": "better word",
            "explanation": "short explanation"
        }
    ],
    "sentence_structure_suggestions": [
        {
            "original": "original sentence",
            "suggestion": "improved sentence",
            "explanation": "short explanation"
        }
    ],
    "corrected_writing": "The complete corrected version of the student's writing."
}

If there are no errors for a category, return an empty array.

Student writing:

{$writing}
PROMPT;

        $url = "https://generativelanguage.googleapis.com/v1beta/models/{$this->model}:generateContent";

        $response = Http::timeout(60)
            ->withHeaders([
                'x-goog-api-key' => $this->apiKey,
                'Content-Type' => 'application/json',
            ])
            ->post($url, [
                'contents' => [
                    [
                        'parts' => [
                            [
                                'text' => $prompt,
                            ],
                        ],
                    ],
                ],

                'generationConfig' => [
                    'responseMimeType' => 'application/json',
                    'temperature' => 0.2,
                ],
            ]);

        if ($response->failed()) {
            throw new Exception(
                'Gemini API error: ' . $response->body()
            );
        }

        $text = $response->json(
            'candidates.0.content.parts.0.text'
        );

        if (!$text) {
            throw new Exception(
                'Gemini did not return an analysis.'
            );
        }

        $analysis = json_decode($text, true);

        if (json_last_error() !== JSON_ERROR_NONE) {
            throw new Exception(
                'Gemini returned invalid JSON.'
            );
        }

        return $analysis;
    }
}
