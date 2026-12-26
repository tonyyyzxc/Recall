<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Topic extends Model
{
    protected $fillable = ['subject_id', 'name', 'status', 'explanation', 'explained_at'];

    protected function casts(): array
    {
        return [
            'explanation' => 'array',
            'explained_at' => 'datetime',
        ];
    }

    public function isSuggested(): bool
    {
        return in_array($this->status, ['pending', 'suggested'], true);
    }

    public function subject(): BelongsTo
    {
        return $this->belongsTo(Subject::class);
    }

    public function sections(): HasMany
    {
        return $this->hasMany(NoteSection::class);
    }

    public function questions(): HasMany
    {
        return $this->hasMany(Question::class);
    }

    public function mastery(): HasMany
    {
        return $this->hasMany(Mastery::class);
    }
}
