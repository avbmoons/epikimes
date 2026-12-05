<?php

namespace App\Models;

use App\Enums\Currency;
use App\Traits\Translatable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Item extends Model
{
    use HasFactory, Translatable;

    protected $table = 'items';

    protected $fillable = [
        'id',
        'title',
        'title_ru',
        'description',
        'description_ru',
        'palette',
        'size',
        'currency',
        'cost',
        'year',
        'file_path',
        'category_id',
        'is_new',        
        'status',
    ];

    protected $casts = [
        'color_ids' => 'array',
        'cost' => 'decimal:2',
        'currency' => Currency::class,
    ];

    public function categories()
    {
        return $this->belongsTo(Category::class, 'category_id', 'id');
    }

    public function colors(): BelongsToMany
    {
        return $this->belongsToMany(Color::class, 'item_has_colors', 'item_id', 'color_id', 'id', 'id');
    }

    public function images()
    {
        return $this->hasMany(ItemImage::class)->orderByDesc('is_main');
    }

    public function mainImage()
    {
        return $this->hasOne(ItemImage::class)->where('is_main', true);
    }

    public function getCoverUrlAttribute(): string
    {
        $image = $this->mainImage ?? $this->images->first();

        return $image
        ? asset('storage/catalog/'.$image->file_path)
        : asset('images/no-image.png');
    }
}
