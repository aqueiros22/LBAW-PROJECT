<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PageController extends Controller
{
    public function about()
    {
        return view('pages.extra.about');
    }

    public function features()
    {
        return view('pages.extra.features');
    }

    public function contacts()
    {
        return view('pages.extra.contacts');
    }
}
