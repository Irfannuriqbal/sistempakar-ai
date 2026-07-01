<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Kerusakan extends Model
{
    use HasFactory;

    protected $table = 'kerusakans';
    protected $fillable = ['kode', 'nama', 'rekomendasi'];
    public $timestamps = true;

    public function rules(): HasMany
    {
        return $this->hasMany(Rule::class);
    }

    public function diagnosas(): HasMany
    {
        return $this->hasMany(Diagnosa::class);
    }
}
