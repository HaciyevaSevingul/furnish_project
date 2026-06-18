<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Contact extends Model
{
    use HasFactory;

    // Bazaya hansı sütunların yazılmasına icazə verdiyimizi bura qeyd edirik
    protected $fillable = [
        'name', 
        'email', 
        'subject', 
        'message', 
        'is_read'
    ];
}