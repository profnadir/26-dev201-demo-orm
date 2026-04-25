<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Article extends Model
{
    protected $fillable = [
        'title',
        'user_id',
        'content'
    ];

    //relations

    // belongs to user
    public function user(){
        return $this->belongsTo(User::class);
    }

    // has many comments

    public function comments(){
        return $this->hasMany(Comment::class);
    }

}


