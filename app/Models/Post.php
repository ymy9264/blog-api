<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Post extends Model
{
    protected $fillable = [
        'category_id',
        'title',
        'slug',
        'content',
        'cover',
        'status',
        'published_at',
    ];

    // 一篇文章属于一个分类
    public function category()
    {
        return $this->belongsTo(Category::class);
    }
}
