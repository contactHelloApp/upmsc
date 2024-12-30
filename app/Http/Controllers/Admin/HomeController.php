<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Page;
use App\Models\GalleryImage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class HomeController extends Controller
{
    public function edit()
    {
        // Récupérer la page d'accueil
        $page = Page::where('name', 'home')->firstOrCreate([
            'name' => 'home'
        ]);

        // Récupérer les images de la galerie
        $gallery_images = GalleryImage::all();

        return view('admin.edit.home', compact('page', 'gallery_images'));
    }

    public function update(Request $request)
    {
        $request->validate([
            'hero_title' => 'required|string|max:255',
            'hero_description' => 'required|string',
            'hero_image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'hero_image_2' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'hero_image_3' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048'
        ]);

        $page = Page::where('name', 'home')->firstOrCreate(['name' => 'home']);
        $page->hero_title = $request->hero_title;
        $page->hero_description = $request->hero_description;

        // Gérer chaque image
        foreach(['hero_image', 'hero_image_2', 'hero_image_3'] as $imageField) {
            if ($request->hasFile($imageField)) {
                if ($page->$imageField) {
                    Storage::disk('public')->delete($page->$imageField);
                }
                $path = $request->file($imageField)->store('hero-images', 'public');
                $page->$imageField = $path;
            }
        }

        $page->save();

        return redirect()->back()->with('success', 'Page d\'accueil mise à jour avec succès');
    }
}
