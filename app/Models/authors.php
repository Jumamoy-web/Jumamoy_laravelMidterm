<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Books;



class authors extends Model
{
    public function books(){
        $this->hasMany(Books::class);
    }
    //
}
