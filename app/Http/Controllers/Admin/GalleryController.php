<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\GalleryImage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class GalleryController extends Controller
{
    public function update(Request $request)
    {
        $request->validate([
            'new_images.*' => 'image|mimes:jpeg,png,jpg,gif|max:2048',
            'new_image_titles.*' => 'nullable|string|max:255',
            'image_titles.*' => 'nullable|string|max:255'
        ]);

        // Mise à jour des titres des images existantes
        if ($request->has('image_titles')) {
            foreach ($request->image_titles as $id => $title) {
                GalleryImage::where('id', $id)->update(['title' => $title]);
            }
        }

        // Ajout de nouvelles images
        if ($request->hasFile('new_images')) {
            foreach ($request->file('new_images') as $index => $image) {
                $path = $image->store('gallery-images', 'public');
                GalleryImage::create([
                    'path' => $path,
                    'title' => $request->new_image_titles[$index] ?? $image->getClientOriginalName()
                ]);
            }
        }

        return redirect()->back()->with('success', 'Galerie mise à jour avec succès');
    }

    public function destroy($id)
    {
        $image = GalleryImage::findOrFail($id);

        // Supprimer le fichier physique
        Storage::disk('public')->delete($image->path);

        // Supprimer l'enregistrement de la base de données
        $image->delete();

        return response()->json(['success' => true]);
    }
}
