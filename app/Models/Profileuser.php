<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Profileuser extends Model
{
    use HasFactory;
    protected $fillable =['name','email','phone','category','address','youtube_link','instagram_link','twitter_link','linkedin_link','facebook_link','telegram_link','tiktok_link','quora_link','whatsup_link','threads_link','other_Platform','other_link'];
}
