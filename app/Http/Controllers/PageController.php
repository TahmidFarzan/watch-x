<?php

namespace App\Http\Controllers;

use Inertia\Inertia;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class PageController extends Controller
{
    public function home(Request $Request)
    {
        return Inertia::render('Home');
    }

    public function upload(Request $Request)
    {
        return "upload";
    }
}
