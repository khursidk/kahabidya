<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Video extends Model
{
    use HasFactory;
    protected $fillable = [
        'title', 'duration', 'views', 'genre', 'description', 'thumbnail', 'video',
    ];

   // app/Models/Video.php
protected $casts = [
    'genre' => 'array',
];

}
 
