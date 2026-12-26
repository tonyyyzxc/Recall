<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;

class User extends Authenticatable
{
    use HasFactory;

    protected $primaryKey = 'user_id';

    public $timestamps = false;

    protected $fillable = [
        'name',
        'email',
        'password_hash',
    ];

    protected $hidden = [
        'password_hash',
    ];

    public function getAuthPasswordName(): string
    {
        return 'password_hash';
    }

    public function subjects(): HasMany
    {
        return $this->hasMany(Subject::class, 'user_id', 'user_id');
    }

    public function notes(): HasMany
    {
        return $this->hasMany(Note::class, 'user_id', 'user_id');
    }

    public function quizzes(): HasMany
    {
        return $this->hasMany(Quiz::class, 'user_id', 'user_id');
    }

    public function attempts(): HasMany
    {
        return $this->hasMany(Attempt::class, 'user_id', 'user_id');
    }

    public function mastery(): HasMany
    {
        return $this->hasMany(Mastery::class, 'user_id', 'user_id');
    }

    public function chatTurns(): HasMany
    {
        return $this->hasMany(ChatTurn::class, 'user_id', 'user_id');
    }
}
