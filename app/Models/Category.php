<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'slug'];

    // DÜZƏLİŞ BURA EDİLDİ: Bir kateqoriyanın ÇOXLU məhsulu ola bilər
    public function products()
    {
        return $this->hasMany(Product::class);
    }
}