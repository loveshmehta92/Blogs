<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Blog extends Model
{
        protected $table = "Blogs";   // 👈 specify table name here
        public $timestamps=false;

    protected $fillable=[
        'blogs_data',
        'Thumbnail',
        'blog_title',
        'Author',
        'genre'
    ];
}
