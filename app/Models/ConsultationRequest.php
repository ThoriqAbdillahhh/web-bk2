<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ConsultationRequest extends Model
{
    use HasFactory;

    public const TOPICS = [
        'belajar' => 'Kesulitan belajar',
        'motivasi' => 'Semangat dan motivasi',
        'tugas' => 'Mengatur tugas dan waktu',
        'lainnya' => 'Hal lain',
    ];

    public const STATUSES = ['menunggu', 'diproses', 'selesai'];

    protected $fillable = [
        'user_id',
        'topic',
        'message',
        'status',
        'teacher_response',
        'responded_by',
        'responded_at',
    ];

    protected $casts = [
        'responded_at' => 'datetime',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function responder(): BelongsTo
    {
        return $this->belongsTo(User::class, 'responded_by');
    }
}