<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class HomesController extends Controller
{
    public function index() // You need to define the method name here
    {
        return view('homes.index'); // This will load the 'resources/views/home/index.blade.php' file
    }
}
