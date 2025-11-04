<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;

class Datadiri extends Controller
{
     function index(){
        return view('datadiri') ;
    }
}
