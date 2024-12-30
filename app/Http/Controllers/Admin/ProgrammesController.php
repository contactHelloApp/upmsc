<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Page;
use App\Models\Formation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;

class ProgrammesController extends Controller
{
    public function edit()
    {
        // Page pour le contenu statique (hero)
        $page = Page::where('name', 'programmes')->firstOrCreate([
            'name' => 'programmes'
        ]);

        // Récupérer toutes les formations
        $formations = Formation::all();

        return view('admin.edit.programmes', compact('page', 'formations'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'type' => 'required|string|max:255',
            'description' => 'required|string',
            'image' => 'required|image|mimes:jpeg,png,jpg,gif,svg|max:2048'
        ]);

        $formationData = [
            'name' => $request->name,
            'type' => $request->type,
            'description' => $request->description
        ];

        if ($request->hasFile('image')) {
            $formationData['image'] = $request->file('image')->store('formations', 'public');
        }

        Formation::create($formationData);

        return redirect()->back()->with('success', 'Formation créée avec succès');
    }

    public function updateHero(Request $request)
    {
        $page = Page::where('name', 'programmes')->firstOrFail();

        $data = [
            'hero_title' => $request->title,
            'hero_description' => $request->subtitle
        ];

        if ($request->hasFile('image')) {
            if ($page->hero_image) {
                Storage::disk('public')->delete($page->hero_image);
            }
            $data['hero_image'] = $request->file('image')->store('pages/programmes', 'public');
        }

        $page->update($data);

        return redirect()->back()->with('success', 'En-tête mis à jour avec succès');
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'type' => 'required|string|max:255',
            'description' => 'required|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048'
        ]);

        $formation = Formation::findOrFail($id);
        $formationData = [
            'name' => $request->name,
            'type' => $request->type,
            'description' => $request->description
        ];

        if ($request->hasFile('image')) {
            if ($formation->image) {
                Storage::disk('public')->delete($formation->image);
            }
            $formationData['image'] = $request->file('image')->store('formations', 'public');
        }

        $formation->update($formationData);

        return redirect()->back()->with('success', 'Formation mise à jour avec succès');
    }

    public function deleteFormation($id)
    {
        $formation = Formation::findOrFail($id);
        $formation->delete();

        return response()->json(['success' => true]);
    }
}
