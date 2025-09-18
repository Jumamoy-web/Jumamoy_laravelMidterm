<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class Authors extends Controller
{
    public function index(){

        return view('Books.index');

    }

}
