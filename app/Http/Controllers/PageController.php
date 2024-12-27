<?php

namespace App\Http\Controllers;

use App\Models\Page;
use App\Models\Formation;

class PageController extends Controller
{
    public function home()
    {
        return view('pages.home');
    }

    public function programmes()
    {
        $page = Page::where('name', 'programmes')->first();
        $formations = Formation::all();
        return view('pages.programmes', compact('page', 'formations'));
    }

    public function inscription()
    {
        return view('pages.inscription');
    }

    public function contact()
    {
        return view('pages.contact');
    }
}
