<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Gejala extends Model
{
    use HasFactory;

    protected $table = 'gejalas';
    protected $fillable = ['kode', 'deskripsi', 'kategori', 'pertanyaan'];
    public $timestamps = true;

    public function rules(): BelongsToMany
    {
        return $this->belongsToMany(Rule::class, 'rule_gejala', 'gejala_id', 'rule_id');
    }

    public function diagnosaDetails(): HasMany
    {
        return $this->hasMany(DiagnosaDetail::class);
    }
}
