<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Models\Ticket;

/*
|--------------------------------------------------------------------------
| GET /api/tickets — Liste des tickets
|--------------------------------------------------------------------------
*/
Route::get('/tickets', function () {
    return Ticket::with('projet')->get();
});

/*
|--------------------------------------------------------------------------
| POST /api/tickets — Créer un ticket
|--------------------------------------------------------------------------
*/
Route::post('/tickets', function (Request $request) {

    $request->validate([
        'titre' => 'required|string|max:255',
        'description' => 'required|string',
        'priorite' => 'required|string',
        'projet_id' => 'required|integer|exists:projets,id'
    ]);

    $ticket = Ticket::create([
        'titre' => $request->titre,
        'description' => $request->description,
        'priorite' => $request->priorite,
        'statut' => 'A FAIRE',
        'projet_id' => $request->projet_id,
        'temps_estime' => 0,
        'temps_passe' => 0,
    ]);

    return response()->json(
        Ticket::with('projet')->find($ticket->id),
        201
    );
});

/*
|--------------------------------------------------------------------------
| GET /api/tickets/{id} — Ticket précis
|--------------------------------------------------------------------------
*/
Route::get('/tickets/{id}', function ($id) {
    $ticket = Ticket::with('projet')->find($id);

    if (!$ticket) {
        return response()->json(['error' => 'Ticket non trouvé'], 404);
    }

    return $ticket;
});

/*
|--------------------------------------------------------------------------
| PUT /api/tickets/{id} — Modifier un ticket
|--------------------------------------------------------------------------
*/
Route::put('/tickets/{id}', function (Request $request, $id) {

    $ticket = Ticket::find($id);

    if (!$ticket) {
        return response()->json(['error' => 'Ticket non trouvé'], 404);
    }

    $request->validate([
        'titre' => 'string|max:255',
        'description' => 'string',
        'priorite' => 'string',
        'statut' => 'string',
        'projet_id' => 'integer|exists:projets,id'
    ]);

    $ticket->update($request->all());

    return Ticket::with('projet')->find($ticket->id);
});

/*
|--------------------------------------------------------------------------
| DELETE /api/tickets/{id} — Supprimer un ticket
|--------------------------------------------------------------------------
*/
Route::delete('/tickets/{id}', function ($id) {

    $ticket = Ticket::find($id);

    if (!$ticket) {
        return response()->json(['error' => 'Ticket non trouvé'], 404);
    }

    $ticket->delete();

    return response()->json(['message' => 'Ticket supprimé avec succès']);
});
