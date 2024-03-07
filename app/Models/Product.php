<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

use App\Models\Category;
use App\Models\Brand;

class Product extends Model
{
    use HasFactory;
    use SoftDeletes;

    protected $table = 'products';

    protected $dates = ['deleted_at'];

    protected $fillable = [
      'category_id','brand_id','prefix', 'name', 'image', 'description', 'weight', 'stock', 'slider', 'top'
    ];

    public function Category()
    {
        return $this->hasOne(Category::class, 'id', 'category_id');
    }

    public function Brand()
    {
        return $this->hasOne(Brand::class, 'id', 'brand_id');
    }
}
