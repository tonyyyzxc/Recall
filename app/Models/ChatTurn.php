<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ChatTurn extends Model
{
    public const HISTORY_LIMIT = 10;

    protected $fillable = ['user_id', 'question', 'response'];

    protected function casts(): array
    {
        return [
            'response' => 'array',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id', 'user_id');
    }

    public static function recentFor(User $user): Collection
    {
        return static::query()
            ->where('user_id', $user->user_id)
            ->orderByDesc('id')
            ->limit(self::HISTORY_LIMIT)
            ->get()
            ->reverse()
            ->values();
    }

    public static function record(User $user, string $question, array $response): self
    {
        $turn = static::create([
            'user_id' => $user->user_id,
            'question' => $question,
            'response' => $response,
        ]);

        $staleIds = static::query()
            ->where('user_id', $user->user_id)
            ->orderByDesc('id')
            ->pluck('id')
            ->slice(self::HISTORY_LIMIT);

        if ($staleIds->isNotEmpty()) {
            static::query()->whereIn('id', $staleIds->all())->delete();
        }

        return $turn;
    }
}
