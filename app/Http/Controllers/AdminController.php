<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use App\Models\Section;
use App\Models\Image;

class AdminController extends Controller
{
    public function __construct()
    {
        // Le middleware est maintenant géré dans les routes
    }

    public function dashboard()
    {
        return view('admin.dashboard');
    }

    public function editHome()
    {
        $sections = Section::where('page', 'home')->get()->keyBy('name');
        $galleryImages = Image::where('section', 'gallery')
            ->orderBy('order')
            ->get();

        // S'assurer que toutes les sections nécessaires existent
        $requiredSections = ['hero', 'gallery'];
        foreach ($requiredSections as $sectionName) {
            if (!isset($sections[$sectionName])) {
                $sections[$sectionName] = Section::create([
                    'name' => $sectionName,
                    'page' => 'home',
                    'content' => json_encode([])
                ]);
            }
        }

        return view('admin.edit.home', compact('sections', 'galleryImages'));
    }

    public function updateHome(Request $request)
    {
        // La mise à jour se fait maintenant section par section via les routes spécifiques
        return redirect()->route('admin.home.edit')
            ->with('success', 'La page d\'accueil a été mise à jour avec succès.');
    }

    public function editAbout()
    {
        // Logique pour éditer la page à propos
        return view('admin.edit.about');
    }

    public function editContact()
    {
        // Logique pour éditer la page contact
        return view('admin.edit.contact');
    }

    public function showLoginForm()
    {
        return view('admin.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        if (Auth::attempt($credentials)) {
            $user = Auth::user();

            if ($user->is_admin) {
                $request->session()->regenerate();
                return redirect()->intended(route('admin.dashboard'));
            }

            Auth::logout();
            return back()->withErrors([
                'email' => 'Vous n\'avez pas les droits d\'administration.',
            ]);
        }

        return back()->withErrors([
            'email' => 'Les identifiants fournis ne correspondent pas à nos enregistrements.',
        ]);
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/');
    }

    public function editHeroSection()
    {
        $content = json_decode(Storage::get('content/sections/hero.json') ?? '{}');
        return view('admin.edit.sections.hero', compact('content'));
    }

    public function editPresentationSection()
    {
        $content = json_decode(Storage::get('content/sections/presentation.json') ?? '{}');
        return view('admin.edit.sections.presentation', compact('content'));
    }

    public function editProgrammesSection()
    {
        $content = json_decode(Storage::get('content/sections/programmes.json') ?? '{}');
        return view('admin.edit.sections.programmes', compact('content'));
    }

    public function editCertificationSection()
    {
        $content = json_decode(Storage::get('content/sections/certification.json') ?? '{}');
        return view('admin.edit.sections.certification', compact('content'));
    }

    public function editInscriptionSection()
    {
        $content = json_decode(Storage::get('content/sections/inscription.json') ?? '{}');
        return view('admin.edit.sections.inscription', compact('content'));
    }

    public function editGallerySection()
    {
        $content = json_decode(Storage::get('content/sections/gallery.json') ?? '{}');
        return view('admin.edit.sections.gallery', compact('content'));
    }

    public function updateHeroSection(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'subtitle' => 'required|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048'
        ]);

        // Gérer l'upload de l'image si présente
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('hero', 'public');
            $validated['image'] = $imagePath;
        }

        // Mise à jour des données dans la base de données
        $section = Section::where('name', 'hero')->first();
        $section->update([
            'content' => json_encode([
                'title' => $validated['title'],
                'subtitle' => $validated['subtitle'],
                'image' => $validated['image'] ?? $section->content['image'] ?? null,
            ])
        ]);

        return redirect()->back()->with('success', 'Section héro mise à jour avec succès');
    }

    public function updatePresentationSection(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string',
        ]);

        $section = Section::where('name', 'presentation')->first();
        $section->update([
            'content' => json_encode([
                'title' => $validated['title'],
                'content' => $validated['content'],
            ])
        ]);

        return redirect()->back()->with('success', 'Section présentation mise à jour avec succès');
    }

    public function updateProgrammesSection(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'programmes' => 'required|array',
            'programmes.*.title' => 'required|string|max:255',
            'programmes.*.description' => 'required|string',
        ]);

        $section = Section::where('name', 'programmes')->first();
        $section->update([
            'content' => json_encode($validated)
        ]);

        return redirect()->back()->with('success', 'Section programmes mise à jour avec succès');
    }

    public function updateCertificationSection(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'certifications' => 'required|array',
            'certifications.*.title' => 'required|string|max:255',
            'certifications.*.description' => 'required|string',
        ]);

        $section = Section::where('name', 'certification')->first();
        $section->update([
            'content' => json_encode($validated)
        ]);

        return redirect()->back()->with('success', 'Section certification mise à jour avec succès');
    }

    public function updateInscriptionSection(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
        ]);

        $section = Section::where('name', 'inscription')->first();
        $section->update([
            'content' => json_encode($validated)
        ]);

        return redirect()->back()->with('success', 'Section inscription mise à jour avec succès');
    }

    public function updateGallerySection(Request $request)
    {
        $request->validate([
            'images' => 'nullable|array',
            'images.*' => 'image|mimes:jpeg,png,jpg,gif|max:2048',
            'image_titles' => 'nullable|array',
            'image_titles.*' => 'nullable|string|max:255'
        ]);

        // Gérer les nouvelles images
        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $index => $imageFile) {
                $path = $imageFile->store('gallery', 'public');
                Image::create([
                    'title' => $request->image_titles[$index] ?? null,
                    'path' => $path,
                    'section' => 'gallery',
                    'order' => Image::where('section', 'gallery')->count()
                ]);
            }
        }

        // Mettre à jour les titres des images existantes
        if ($request->has('existing_image_titles')) {
            foreach ($request->existing_image_titles as $imageId => $title) {
                Image::where('id', $imageId)->update(['title' => $title]);
            }
        }

        return redirect()->back()->with('success', 'Galerie mise à jour avec succès');
    }

    public function deleteImage($id)
    {
        $image = Image::findOrFail($id);
        Storage::disk('public')->delete($image->path);
        $image->delete();

        return response()->json(['success' => true]);
    }

    public function editProgrammes()
    {
        $sections = Section::whereIn('name', ['programmes'])
            ->get()
            ->keyBy('name');

        return view('admin.edit.programmes', compact('sections'));
    }

    public function editInscription()
    {
        $sections = Section::whereIn('name', ['inscription'])
            ->get()
            ->keyBy('name');

        return view('admin.edit.inscription', compact('sections'));
    }

    public function updateInscriptionDocuments(Request $request)
    {
        $validated = $request->validate([
            'documents' => 'required|array',
            'documents.*' => 'required|string|max:255'
        ]);

        $section = Section::where('name', 'inscription')->first();
        $content = $section->content;
        $content['documents'] = $validated['documents'];
        $section->update(['content' => $content]);

        return redirect()->back()->with('success', 'Documents mis à jour avec succès');
    }

    public function getFormations()
    {
        $section = Section::where('name', 'formations')->first();
        return response()->json($section->content['formations'] ?? []);
    }

    public function storeFormation(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'duration' => 'required|string|max:50'
        ]);

        $section = Section::where('name', 'formations')->first();
        $content = $section->content ?? ['formations' => []];
        $content['formations'][] = $validated;
        $section->update(['content' => $content]);

        return redirect()->back()->with('success', 'Formation ajoutée avec succès');
    }

    public function updateFormation(Request $request, $index)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'duration' => 'required|string|max:50'
        ]);

        $section = Section::where('name', 'formations')->first();
        $content = $section->content;
        $content['formations'][$index] = $validated;
        $section->update(['content' => $content]);

        return redirect()->back()->with('success', 'Formation mise à jour avec succès');
    }

    public function deleteFormation($index)
    {
        $section = Section::where('name', 'formations')->first();
        $content = $section->content;
        unset($content['formations'][$index]);
        $content['formations'] = array_values($content['formations']); // Réindexer le tableau
        $section->update(['content' => $content]);

        return redirect()->back()->with('success', 'Formation supprimée avec succès');
    }

    public function updateFormations(Request $request)
    {
        $validated = $request->validate([
            'formations' => 'required|array',
            'formations.*.title' => 'required|string|max:255',
            'formations.*.description' => 'required|string',
            'formations.*.duration' => 'required|string|max:50'
        ]);

        $section = Section::where('name', 'formations')->first();
        $section->update(['content' => $validated]);

        return redirect()->back()->with('success', 'Formations mises à jour avec succès');
    }
}
