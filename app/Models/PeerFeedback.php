<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PeerFeedback extends Model
{
    protected $table = 'peer_feedback';

    protected $fillable = [
        'assignment_id',

        // Idea Development
        'idea_score',
        'idea_comment',
        'idea_suggestion',

        // Writing Clarity
        'clarity_score',
        'clarity_comment',
        'clarity_suggestion',

        // Paragraph Organisation
        'organisation_score',
        'organisation_comment',
        'organisation_suggestion',

        // Teacher Validation
        'teacher_rating',
        'teacher_guidance',
        'teacher_reviewed_at',
    ];

    protected $casts = [
        'idea_score' => 'integer',
        'clarity_score' => 'integer',
        'organisation_score' => 'integer',
        'teacher_rating' => 'integer',
        'teacher_reviewed_at' => 'datetime',
    ];

    // Feedback belongs to one assignment
    public function assignment(): BelongsTo
    {
        return $this->belongsTo(
            PeerFeedbackAssignment::class,
            'assignment_id'
        );
    }
}