<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ChatbotDiagnosis extends Model
{
    use HasFactory;

    protected $table = 'chatbot_diagnoses';

    protected $fillable = [
        'user_id',
        'keluhan_asli',
        'gejala_terdeteksi',
        'nama_diagnosa',
        'tingkat_kecocokan',
    ];

    protected $casts = [
        'gejala_terdeteksi' => 'array',
        'tingkat_kecocokan' => 'float',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
