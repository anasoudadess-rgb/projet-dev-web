<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Project;

class ProjetController extends Controller
{
    public function index()
    {
        $projets = Project::all();
        return view('projets.index', compact('projets'));
    }

    public function create()
    {
        return view('projets.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nom' => 'required|string|max:255',
            'description' => 'nullable|string',
            'budget' => 'nullable|string|max:255',
            'deadline' => 'nullable|date',
        ]);

        Project::create([
            'nom' => $request->nom,
            'description' => $request->description,
            'budget' => $request->budget,
            'deadline' => $request->deadline,
        ]);

        return redirect()->route('projets.index')
            ->with('success', 'Projet créé avec succès.');
    }

    public function destroy($id)
    {
        $projet = Project::findOrFail($id);

        if ($projet->tickets()->count() > 0) {
            return redirect()->route('projets.index')
                ->with('error', 'Impossible de supprimer ce projet : des tickets y sont encore associés.');
        }

        $projet->delete();

        return redirect()->route('projets.index')
            ->with('success', 'Projet supprimé avec succès.');
    }
}
