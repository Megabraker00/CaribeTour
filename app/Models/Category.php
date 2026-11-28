<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphOne;
use Illuminate\Database\Eloquent\Relations\MorphMany;

/**
 * @property-read array $meta Contenido de meta_data (p. ej. description).
 */
use App\Models\Concerns\BelongsToStatus;
use App\Models\Concerns\ReadsPlainMetaDescription;
use App\Support\RichHtml;

class Category extends Model
{
    use BelongsToStatus;
    use HasFactory;
    use ReadsPlainMetaDescription;

    protected $table = 'categories';

    protected $fillable = [
        'name',
        'slug',
        'parent_id',
        'status_id',
    ];

    public function __toString()
    {
        return $this->name;
    }

    public function products(): HasMany
    {
        return $this->hasMany(Product::class);
    }

    public function parentCategory(): BelongsTo
    {
        return $this->belongsTo(Category::class, 'parent_id');
    }

    public function subCategories(): HasMany
    {
        return $this->hasMany(Category::class, 'parent_id');
    }

    /**
     * Visible en la web: está activa y, si tiene padre, el padre también.
     */
    public function scopePubliclyAvailable(Builder $query): Builder
    {
        return $query
            ->whereStatusSlug(Status::CATEGORY_ACTIVE)
            ->where(function (Builder $category) {
                $category->whereNull('parent_id')
                    ->orWhereHas('parentCategory', function (Builder $parent) {
                        $parent->whereStatusSlug(Status::CATEGORY_ACTIVE);
                    });
            });
    }

    public function isPubliclyAvailable(): bool
    {
        return static::query()->whereKey($this->id)->publiclyAvailable()->exists();
    }

    public function fullSlug(): string
    {
        $ret = [
            $this->parentCategory?->slug,
            $this->slug,
        ];

        return implode('/', array_filter($ret));
    }

    public function images(): MorphMany
    {
        return $this->morphMany(Image::class, 'imageable');
    }

    public function metaData(): MorphOne
    {
        return $this->morphOne(Metadata::class, 'meta_dataable');
    }

    public function getMetaAttribute(): array
    {
        $meta = $this->metaData?->meta_data;
        if (!is_array($meta)) {
            return [];
        }

        if (isset($meta['description']) && is_string($meta['description'])) {
            $meta['description'] = RichHtml::clean($meta['description']);
        }

        return $meta;
    }

    public function mainImage()
    {
        return $this->images()->where('is_main', 1)->first()
            ?? $this->images()->first()
            ?? new Image();
    }
}
