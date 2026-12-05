<?php

namespace App\Models;

use App\Traits\Translatable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    use HasFactory, Translatable;

    protected $table = 'categories';

    protected $fillable = [
        'id',
        'title',
        'title_ru',
        'description',
        'description_ru',
        'status',
    ];

    public function itemsFromCategory()
    {
        return $this->hasMany(Item::class);
    }
}
