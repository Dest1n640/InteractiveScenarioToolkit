<?php

namespace App\Models;

use App\Events\PostPublished;
use Carbon\CarbonInterface;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Post extends Model
{
    protected $fillable = ['title', 'body'];

    protected $casts = [
        'scheduled_at' => 'datetime',
        'published_at' => 'datetime',
    ];

    public function comments(): HasMany
    {
        return $this->hasMany(Comment::class);
    }

    public function publish(?CarbonInterface $scheduledBefore = null): void
    {
        $post = self::query()->whereKey($this->id)->whereNull('published_at');

        if ($scheduledBefore !== null) {
            $post->where('scheduled_at', '<=', $scheduledBefore);
        }

        if ($post->update(['published_at' => now(), 'scheduled_at' => null])) {
            PostPublished::dispatch($this->id);
        }
    }
}
