<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

/**
 * @property int $id
 * @property int $user_id
 * @property string $body
 * @property ?Carbon $created_at
 * @property ?Carbon $updated_at
 */
class Post extends Model
{
    protected $fillable = [
        'body',
        'user_id',
    ];
}
