<?php

namespace App\Http\Controllers;

use App\Models\Ticket;
use App\Models\Project;
use Illuminate\Http\Request;

class TicketController extends Controller
{
    public function index()
    {
        $tickets = Ticket::with('projet')->get();
        return view('tickets.index', compact('tickets'));
    }

    public function create()
    {
        $projets = Project::all();
        return view('tickets.create', compact('projets'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'titre' => 'required|string|max:255',
            'description' => 'nullable|string',
            'priorite' => 'required|string',
            'projet_id' => 'required|integer',
        ]);

        Ticket::create([
            'titre' => $request->titre,
            'description' => $request->description,
            'priorite' => $request->priorite,
            'statut' => 'A FAIRE',
            'projet_id' => $request->projet_id,
            'temps_estime' => 0,
            'temps_passe' => 0,
        ]);

        return redirect()->route('tickets.index')
            ->with('success', 'Ticket créé avec succès.');
    }
    public function details($id)
    {
        $ticket = Ticket::with('projet')->findOrFail($id);
        return view('tickets.details', compact('ticket'));
    }
    public function edit($id)
    {
        $ticket = Ticket::findOrFail($id);
        $projets = Project::all();
        return view('tickets.edit', compact('ticket', 'projets'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'titre' => 'required|string|max:255',
            'description' => 'nullable|string',
            'priorite' => 'required|string',
            'statut' => 'required|string',
            'projet_id' => 'required|integer',
        ]);

        $ticket = Ticket::findOrFail($id);

        $ticket->update([
            'titre' => $request->titre,
            'description' => $request->description,
            'priorite' => $request->priorite,
            'statut' => $request->statut,
            'projet_id' => $request->projet_id,
        ]);

        return redirect()->route('tickets.details', $ticket->id)
            ->with('success', 'Ticket mis à jour avec succès.');
    }


}
