<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    protected $fillable = ['category_id', 'title', 'image', 'price', 'description', 'is_featured'];

    // Hər bir məhsul YALNIZ BİR kateqoriyaya məxsusdur
    public function category()
    {
        return $this->belongsTo(Category::class);
    }
}