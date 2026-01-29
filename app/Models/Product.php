<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class Product extends Model
{
    /** @use HasFactory<\Database\Factories\ProductFactory> */
    use HasFactory;

    protected $fillable = [
        'category_id',
        'name',
        'slug',
        'description',
        'image',
        'price',
        'compare_price',
        'sku',
        'stock',
        'track_stock',
        'weight',
        'attributes',
        'status',
        'is_featured',
    ];

    protected function casts(): array
    {
        return [
            'price' => 'decimal:2',
            'compare_price' => 'decimal:2',
            'weight' => 'decimal:2',
            'track_stock' => 'boolean',
            'is_featured' => 'boolean',
            'attributes' => 'array',
        ];
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function reviews(): HasMany
    {
        return $this->hasMany(Review::class);
    }

    public function approvedReviews()
    {
        return $this->reviews()->where('approved', true);
    }

    public function getAverageRatingAttribute()
    {
        return $this->approvedReviews()->avg('rating') ?? 0;
    }

    public function getTotalReviewsAttribute()
    {
        return $this->approvedReviews()->count();
    }

    public function orderItems(): BelongsToMany
    {
        return $this->belongsToMany(OrderItem::class);
    }

    public function inStock(): bool
    {
        return $this->stock > 0;
    }

    public function scopeActive($query): void
    {
        $query->where('status', 'active');
    }

    public function scopeFeatured($query): void
    {
        $query->where('is_featured', true);
    }

    public function scopeInStock($query): void
    {
        $query->where('stock', '>', 0);
    }

    public function scopeByCategory($query, $categoryId): void
    {
        $query->where('category_id', $categoryId);
    }

    public function getPriceAttribute($value): float
    {
        return (float) $value;
    }

    public function getFormattedPriceAttribute(): string
    {
        return '$' . number_format($this->price, 2);
    }

    public function getFormattedComparePriceAttribute(): ?string
    {
        return $this->compare_price ? '$' . number_format($this->compare_price, 2) : null;
    }

    public function getDiscountPercentageAttribute(): ?float
    {
        if (!$this->compare_price || $this->compare_price <= $this->price) {
            return null;
        }

        return round((($this->compare_price - $this->price) / $this->compare_price) * 100, 1);
    }

    protected static function boot(): void
    {
        parent::boot();

        static::creating(function ($product) {
            $product->slug = $product->slug ?: Str::slug($product->name);
            $product->sku = $product->sku ?: 'SKU-' . strtoupper(Str::random(8));
        });

        static::updating(function ($product) {
            if ($product->isDirty('name') && !$product->slug) {
                $product->slug = Str::slug($product->name);
            }
        });
    }
}
