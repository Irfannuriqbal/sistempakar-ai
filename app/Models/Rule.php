<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Rule extends Model
{
    use HasFactory;

    protected $table = 'rules';
    protected $fillable = ['kode', 'kerusakan_id', 'operator'];
    public $timestamps = true;

    public function kerusakan(): BelongsTo
    {
        return $this->belongsTo(Kerusakan::class);
    }

    public function gejalas(): BelongsToMany
    {
        return $this->belongsToMany(Gejala::class, 'rule_gejala', 'rule_id', 'gejala_id');
    }
}
