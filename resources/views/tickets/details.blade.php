@extends('layout')

@section('title', 'Détails du Ticket #' . $ticket->id)

@section('content')

<div class="page-title-bar">
    <a href="{{ route('tickets.index') }}" class="btn-secondary">← Retour</a>

    <a href="{{ route('tickets.edit', $ticket->id) }}" class="btn-primary">
        Modifier ce ticket
    </a>
</div>

<div class="ticket-detail-grid">

    <!-- Partie principale -->
    <div class="ticket-main-info">
        <div class="info-box">

            <h1>#{{ $ticket->id }} — {{ $ticket->titre }}</h1>

            <p class="description">
                {{ $ticket->description }}
            </p>

        </div>
    </div>

    <!-- Sidebar -->
    <aside class="ticket-sidebar">
        <div class="info-box">
            <h3>Informations</h3>

            <div class="meta-item">
                <strong>Projet :</strong>
                {{ $ticket->projet ? $ticket->projet->nom : 'Projet introuvable' }}
            </div>

            <div class="meta-item">
                <strong>Priorité :</strong>
                {{ $ticket->priorite }}
            </div>

            <div class="meta-item">
                <strong>Statut :</strong>
                {{ $ticket->statut }}
            </div>

            <div class="meta-item">
                <strong>Créé le :</strong>
                {{ $ticket->created_at->format('d/m/Y H:i') }}
            </div>

        </div>
    </aside>

</div>

@endsection
