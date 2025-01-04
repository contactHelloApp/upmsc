<?php

namespace App\Http\Controllers;

use App\Models\Page;
use App\Models\GalleryImage;
use App\Models\Formation;
use Illuminate\Http\Request;

class PageController extends Controller
{
    public function index()
    {
        // Récupérer les données de la page d'accueil
        $page = Page::where('name', 'home')->first();

        // Récupérer les images de la galerie avec pagination pour l'affichage principal
        $gallery_images = GalleryImage::paginate(6);

        // Récupérer toutes les images pour la modal
        $all_gallery_images = GalleryImage::all();

        return view('pages.home', compact('page', 'gallery_images', 'all_gallery_images'));
    }

    public function programmes()
    {
        $page = Page::where('name', 'programmes')->first();
        $formations = Formation::all();

        return view('pages.programmes', compact('page', 'formations'));
    }

    public function inscription()
    {
        $page = Page::where('name', 'inscription')->first();
        return view('pages.inscription', compact('page'));
    }

    public function contact()
    {
        $page = Page::where('name', 'contact')->first();
        return view('pages.contact', compact('page'));
    }
}
