<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    protected $fillable = [
        'category_name',
        'slug',
        'description',
        'image',
        'seo_title',
        'meta_description',
        'status',
    ];

    public function products()
    {
        return $this->hasMany(Product::class);
    }
}