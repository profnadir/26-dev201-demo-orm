<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Carte extends Model
{
    protected $fillable = ['numero','ville','user_id'];

    // carte belongsto user

    public function user(){
        return $this->belongsTo(User::class);
    }
}
