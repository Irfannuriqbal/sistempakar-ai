<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DiagnosaDetail extends Model
{
    use HasFactory;

    protected $table = 'diagnosa_details';
    protected $fillable = ['diagnosa_id', 'gejala_id', 'jawaban'];
    public $timestamps = true;

    public function diagnosa(): BelongsTo
    {
        return $this->belongsTo(Diagnosa::class);
    }

    public function gejala(): BelongsTo
    {
        return $this->belongsTo(Gejala::class);
    }
}
