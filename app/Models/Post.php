<?php

namespace App\Models;

use App\Core\BaseModel;

class Post extends BaseModel
{
    protected $table = 'posts';
    protected $fillable = ['title', 'content', 'image', 'category_id', 'created_by', 'updated_by'];
}