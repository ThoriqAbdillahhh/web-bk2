<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Laravel\Sanctum\HasApiTokens;
use Spatie\Permission\Traits\HasRoles;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable, HasRoles;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'nickname',
        'classroom_id',
        'consent_at',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
        'consent_at' => 'datetime',
        'password' => 'hashed',
    ];

    public function getDisplayNameAttribute(): string
    {
        return $this->nickname ?: ($this->hasRole('guru') ? 'Guru BK' : 'Siswa');
    }

    public function classroom(): BelongsTo
    {
        return $this->belongsTo(Classroom::class);
    }

    public function missionProgress(): HasMany
    {
        return $this->hasMany(MissionProgress::class);
    }

    public function challengeAnswers(): HasMany
    {
        return $this->hasMany(ChallengeAnswer::class);
    }

    public function reflections(): HasMany
    {
        return $this->hasMany(Reflection::class);
    }

    public function reflectionFeedback(): HasMany
    {
        return $this->hasMany(ReflectionFeedback::class, 'teacher_id');
    }

    public function observationsMade(): HasMany
    {
        return $this->hasMany(Observation::class, 'observer_id');
    }

        public function consultationRequests(): HasMany
    {
        return $this->hasMany(ConsultationRequest::class);
    }

    public function designReviews(): HasMany
    {
    return $this->hasMany(DesignReview::class, 'reviewer_id');
    }

}
