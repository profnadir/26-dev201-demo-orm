<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Comment extends Model
{
    use HasFactory;

    protected $fillable = ['content', 'author', 'article_id'];

    //belongs to singulier
    public function article()
    {
        return $this->belongsTo(Article::class);
    }
}
