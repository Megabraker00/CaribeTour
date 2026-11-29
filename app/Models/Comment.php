<?php

namespace App\Models;

use App\Models\Concerns\BelongsToStatus;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Comment extends Model
{
    use BelongsToStatus;
    use HasFactory;

    protected $table = 'blog_comments';

    protected $fillable = [
        'name',
        'email',
        'comment',
        'blog_id',
        'status_id',
    ];

    public function blog(): BelongsTo
    {
        return $this->belongsTo(Blog::class);
    }
}
