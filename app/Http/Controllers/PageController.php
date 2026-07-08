<?php

namespace App\Http\Controllers;

class PageController extends Controller
{
    public function home()
    {
        return view('home', ['active' => 'home']);
    }

    public function about()
    {
        return view('about', ['active' => 'about']);
    }

    public function products()
    {
        return view('products', ['active' => 'products']);
    }

    public function contact()
    {
        return view('contact', ['active' => 'contact']);
    }

    public function insights()
    {
        return view('insights', ['active' => 'insights']);
    }

    public function admin()
    {
        return view('admin');
    }
}
