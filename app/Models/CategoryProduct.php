<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Product;

class CategoryProduct extends Model
{
    protected $table = 'category_product';

    protected $primaryKey = 'id_category';

    protected $fillable = [
        'category_name',
        'description'
    ];

    // Relasi ke tabel products
    public function products()
    {
        return $this->hasMany(Product::class, 'id_category', 'id_category');
    }
}