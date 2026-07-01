<?php

namespace App\Models;

use App\Models\ChatbotDiagnosis;
use App\Models\Diagnosa;
use Illuminate\Auth\Authenticatable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Contracts\Auth\Authenticatable as AuthenticatableContract;

class User extends Model implements AuthenticatableContract
{
    use HasFactory, Authenticatable;

    protected $table = 'users';
    protected $fillable = ['name', 'email', 'password', 'role'];
    protected $hidden = ['password', 'remember_token'];
    public $timestamps = true;

    public function diagnosas(): HasMany
    {
        return $this->hasMany(Diagnosa::class);
    }

    public function chatbotDiagnoses(): HasMany
    {
        return $this->hasMany(ChatbotDiagnosis::class);
    }

    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    public function isUser(): bool
    {
        return $this->role === 'user';
    }
}
