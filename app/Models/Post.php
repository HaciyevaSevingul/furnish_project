<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Post extends Model
{
    // Cədvələ hansı sahələrin kütləvi şəkildə (mass assignment) 
    // daxil edilə biləcəyini göstəririk
    protected $fillable = [
    'title', 
    'slug', 
    'content', 
    'image', 
    'is_published',
    'author' // Bunu bura əlavə etdik
];

    // Əgər məlumatları tarixlərinə görə sıralamaq istəsəniz 
    // və ya başqa münasibətlər (relation) əlavə etsəniz, burada qeyd edəcəksiniz.
}