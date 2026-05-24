<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $table = 'products';
    public $timestamps = false;
    protected $fillable = [
        'product_name',
        'brand',
        'description',
        'price',
        'image_url',
        'status',
        'category_id'
    ];
    public function category(){
        return $this->belongsTo(
            Category::class,'category_id'
        );
    }
}
