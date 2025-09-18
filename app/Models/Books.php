<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\authors;

class Books extends Model
{
    //
    public function authors(){
        $this->hasMany(authors::class);
    }
    public function categories(){
        $this->hasOne(categories::class);
    }
}
