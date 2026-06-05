<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PageController extends Controller
{
    public function upwork()
    {
        return view('admin.enterprises.upwork');
    }

    public function details()
    {
        return view('admin.enterprises.details');
    }
}
