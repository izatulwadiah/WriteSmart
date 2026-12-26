<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Writing extends Model
{
    protected $fillable = [
        'user_id',
        'title',
        'type',
        'category',
        'question',
        'original_content',
        'final_content',
        'ai_analysis',
        'status',
    ];

    protected $casts = [
        'ai_analysis' => 'array',
    ];

    // Writing belongs to a student
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    // Writing can have peer feedback assignments
    public function peerFeedbackAssignments(): HasMany
    {
        return $this->hasMany(
            PeerFeedbackAssignment::class,
            'writing_id'
        );
    }
}
