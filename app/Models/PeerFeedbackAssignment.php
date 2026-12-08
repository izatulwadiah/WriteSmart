<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class PeerFeedbackAssignment extends Model
{
    protected $fillable = [
        'writing_id',
        'reviewer_id',
        'status',
    ];

    // Assignment belongs to a writing
    public function writing(): BelongsTo
    {
        return $this->belongsTo(Writing::class);
    }

    // Assignment belongs to a student reviewer
    public function reviewer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'reviewer_id');
    }

    // Each assignment has one peer feedback
    public function feedback(): HasOne
    {
        return $this->hasOne(PeerFeedback::class, 'assignment_id');
    }
}