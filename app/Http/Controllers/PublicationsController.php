<?php

namespace App\Http\Controllers;

use App\Models\Publication;
use Illuminate\Http\Request;

class PublicationsController extends Controller
{
    public function index()
    {
        $publications = Publication::all();
        return view('publications.index', compact('publications'));
    }

    public function create()
    {
        return view('publications.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title'        => 'required|string|max:255',
            'description'  => 'nullable|string',
            'published_at' => 'required|date',
        ]);

        Publication::create($request->all());

        return redirect()->route('publications.index')
                         ->with('success', 'Publication created successfully.');
    }

    public function edit(Publication $publication)
    {
        return view('publications.edit', compact('publication'));
    }

    public function update(Request $request, Publication $publication)
    {
        $request->validate([
            'title'        => 'required|string|max:255',
            'description'  => 'nullable|string',
            'published_at' => 'required|date',
        ]);

        $publication->update($request->all());

        return redirect()->route('publications.index')
                         ->with('success', 'Publication updated successfully.');
    }

    public function destroy(Publication $publication)
    {
        $publication->delete();
        return redirect()->route('publications.index')
                         ->with('success', 'Publication deleted successfully.');
    }
}
