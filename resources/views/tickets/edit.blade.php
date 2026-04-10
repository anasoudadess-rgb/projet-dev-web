@extends('layout')

@section('title', 'Modifier Ticket #' . $ticket->id)

@section('content')

<div class="page-title-bar">
    <a href="{{ route('tickets.details', $ticket->id) }}" class="btn-secondary">← Retour</a>
    <h2>Modifier le Ticket</h2>
</div>

<section class="form-container">

    <form action="{{ route('tickets.update', $ticket->id) }}" method="POST" class="creation-form">
        @csrf
        @method('PUT')

        <div class="form-group">
            <label for="title">Titre du ticket</label>
            <input type="text" id="title" name="titre" value="{{ $ticket->titre }}" required>
        </div>

        <div class="form-row">
            <div class="form-group">
                <label for="project">Projet lié</label>
                <select id="project" name="projet_id">
                    @foreach($projets as $projet)
                        <option value="{{ $projet->id }}" {{ $ticket->projet_id == $projet->id ? 'selected' : '' }}>
                            {{ $projet->nom }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="form-group">
                <label for="priority">Priorité</label>
                <select id="priority" name="priorite">
                    <option value="BASSE" {{ $ticket->priorite == 'BASSE' ? 'selected' : '' }}>Basse</option>
                    <option value="MOYENNE" {{ $ticket->priorite == 'MOYENNE' ? 'selected' : '' }}>Moyenne</option>
                    <option value="HAUTE" {{ $ticket->priorite == 'HAUTE' ? 'selected' : '' }}>Haute</option>
                </select>
            </div>
        </div>

        <div class="form-group">
            <label for="status">Statut</label>
            <select id="status" name="statut">
                <option value="A FAIRE" {{ $ticket->statut == 'A FAIRE' ? 'selected' : '' }}>À faire</option>
                <option value="EN COURS" {{ $ticket->statut == 'EN COURS' ? 'selected' : '' }}>En cours</option>
                <option value="TERMINE" {{ $ticket->statut == 'TERMINE' ? 'selected' : '' }}>Terminé</option>
            </select>
        </div>

        <div class="form-group">
            <label for="desc">Description</label>
            <textarea id="desc" name="description" rows="6" required>{{ $ticket->description }}</textarea>
        </div>

        <div class="form-actions">
            <a href="{{ route('tickets.details', $ticket->id) }}" class="btn-outline">Annuler</a>
            <button type="submit" class="btn-primary">Enregistrer</button>
        </div>

    </form>

</section>

@endsection
