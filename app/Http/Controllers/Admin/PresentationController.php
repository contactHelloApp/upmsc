<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Presentation;

class PresentationController extends Controller
{
    public function index()
    {
        $presentations = Presentation::all();
        return view('admin.presentations.index', compact('presentations'));
    }

    public function create()
    {
        return view('admin.presentations.create');
    }

    // Autres méthodes CRUD nécessaires...
}
