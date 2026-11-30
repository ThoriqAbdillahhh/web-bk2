<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DesignReview extends Model
{
    protected $fillable = ['reviewer_id', 'reviewer_type', 'ratings', 'suggestion'];

    protected $casts = ['ratings' => 'array'];

    public function reviewer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'reviewer_id');
    }
}