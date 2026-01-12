<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Blog extends Model
{
    use HasFactory;
    protected $fillable =[
         'name','slug', 'image','tag',
        'description','ref_link','meta_title', 'meta_keyword',
        'created_by','created_at','updated_by',

    ];
    public function comment()
    {
        return $this->hasMany(Comment::class);
    }
}
