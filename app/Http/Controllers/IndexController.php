<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Inertia\Inertia;

class IndexController extends Controller
{
    public function homepage(){
        return Inertia::render('HomePage');
    }
    public function productpage(){
        return Inertia::render('ProductPage');
    }
}
