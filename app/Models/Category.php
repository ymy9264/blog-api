<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    protected $fillable = ['name', 'slug'];

    // 一个分类有多篇文章
    public function posts()
    {
        return $this->hasMany(Post::class);
    }
}
