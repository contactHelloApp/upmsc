<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Page;
use Illuminate\Http\Request;

class ContactController extends Controller
{
    public function edit()
    {
        $page = Page::where('name', 'contact')->firstOrCreate([
            'name' => 'contact'
        ]);

        return view('admin.edit.contact', compact('page'));
    }

    public function update(Request $request)
    {
        // Logique de mise à jour
    }
}
