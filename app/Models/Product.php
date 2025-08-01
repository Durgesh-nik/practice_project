<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;
use App\Traits\HasUuid;

class Product extends Model
{
     use HasUuid;

    protected $keyType = 'string';
    public $incrementing = false;

     public function category()
    {
        return $this->belongsTo(Category::class, 'category_id', 'id');

    }

    public function subCategory()
    {
        return $this->belongsTo(SubCategory::class, 'sub_category_id', 'id');
    }

    protected static function booted()
    {
        static::creating(function ($product) {
            $product->id = Str::uuid();
            $product->slug = static::generateUniqueSlug($product->product_name);
        });
    }

    protected $fillable = [
        'sub_category_id',
        'product_name',
        'slug',
        'product_image',
    ];

    public static function generateUniqueSlug($name)
    {
        $slug = Str::slug($name);
        $original = $slug;
        $count = 1;

        while (static::where('slug', $slug)->exists()) {
            $slug = $original . '-' . $count++;
        }

        return $slug;
    }

    public function getRouteKeyName()
    {
        return 'slug';
    }

    public function productItems()
    {
        return $this->hasMany(ProductItem::class)->latest();
    }
}
