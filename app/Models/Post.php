<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * @property int $id
 * @property int $user_id
 * @property string $body
 * @property ?Carbon $created_at
 * @property ?Carbon $updated_at
 *
 * @property Collection<Comment> $comments
 */
class Post extends Model
{
    protected $fillable = [
        'body',
        'user_id',
    ];

    public function comments(): HasMany
    {
        return $this->hasMany(Comment::class);
    }
}
