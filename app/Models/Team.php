<?php


namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Team extends Model
{
    use HasFactory;

    // Hansı sütunların məlumatla doldurulacağını qeyd edirik
    protected $fillable = [
    'name', 
    'position', 
    'description', // Bura əlavə edildi
    'image', 
    'facebook', 
    'twitter', 
    'linkedin', 
    'status'
];
}