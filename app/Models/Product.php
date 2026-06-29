<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $fillable = [
        'category_id',
        'product_name',
        'slug',
        'description',
        'image',
        'seo_title',
        'meta_description',
        'status',
    ];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }
}