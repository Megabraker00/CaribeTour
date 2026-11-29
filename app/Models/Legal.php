<?php

namespace App\Models;

use App\Models\Concerns\BelongsToStatus;
use App\Support\RichHtml;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;

class Legal extends Model
{
    use BelongsToStatus;
    use HasFactory;

    protected $table = 'legal';

    protected $fillable = [
        'name',
        'slug',
        'content',
        'status_id',
        'created_user_id',
    ];

    public function getContentAttribute(?string $value): string
    {
        return RichHtml::clean($value);
    }

    public function setContentAttribute(?string $value): void
    {
        $this->attributes['content'] = RichHtml::clean($value);
    }

    public function createdUser(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_user_id');
    }

    public function excerpt(int $length = 160): string
    {
        $html = (string) $this->content;
        $html = preg_replace('/<\s*br\s*\/?>/i', "\n", $html) ?? $html;
        $html = preg_replace('/<\/(p|div|h[1-6]|li|blockquote)>/i', "\n", $html) ?? $html;

        $plain = html_entity_decode(strip_tags($html), ENT_QUOTES | ENT_HTML5, 'UTF-8');
        $plain = preg_replace('/[^\S\n]+/u', ' ', $plain) ?? $plain;
        $plain = preg_replace("/\n{3,}/u", "\n\n", $plain) ?? $plain;

        return Str::limit(trim($plain), $length);
    }

    public function excerptHtml(int $length = 160): string
    {
        return nl2br(e($this->excerpt($length)), false);
    }
}
