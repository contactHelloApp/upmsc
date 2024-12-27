<?php

namespace App\Http\Controllers;

use App\Models\Page;
use App\Models\GaleryImage;

class HomeController extends Controller
{
    public function index()
    {
        $page = Page::where('name', 'home')->first();
        $galleryImages = GaleryImage::all();
        return view('pages.home', compact('page', 'galleryImages'));
    }
}
