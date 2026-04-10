@extends('layout')

@section('title', 'Détail Ticket #' . $ticket['id'] . ' | TaskMaster')

@section('content')

<div class="app-container">
    <main class="main-content">

        <header class="main-header">
            <div class="logo-area">
                <img src="{{ asset('logo.png') }}" alt="Logo" class="company-logo">
                <h1>Task<span>Master</span></h1>
            </div>

            <nav class="top-nav">
                <ul>
                    <li><a href="{{ route('dashboard') }}">Tableau de bord</a></li>
                    <li><a href="{{ route('projets.index') }}">Projets</a></li>
                    <li><a href="{{ route('tickets.index') }}">Tickets</a></li>

                    <li class="user-profile-container">
                        <div class="user-info">
                            <span class="avatar">JD</span>
                            <span class="user-name">Jean Dupont</span>
                        </div>
                        <a href="{{ route('login') }}" class="logout-link">Déconnexion</a>
                    </li>
                </ul>
            </nav>
        </header>

        <div class="page-title-bar">
    <a href="{{ route('tickets.index') }}" class="btn-outline">← Retour aux tickets</a>

    <a href="{{ route('tickets.edit', $ticket['id']) }}" class="btn-primary">
        Modifier le ticket
    </a>

    <a href="{{ route('tickets.destroy', $ticket['id']) }}"
       class="btn-delete"
       onclick="return confirm('Voulez-vous vraiment supprimer ce ticket ?');">
       Supprimer
    </a>
</div>


        <div class="ticket-detail-grid">

            <!-- Partie principale -->
            <div class="ticket-main-info">
                <section class="info-box">

                    {{-- Priorité --}}
                    @if ($ticket['priorite'] === 'HAUTE')
                        <span class="badge priority-high">Haute Priorité</span>
                    @elseif ($ticket['priorite'] === 'MOYENNE')
                        <span class="badge priority-medium">Priorité Moyenne</span>
                    @else
                        <span class="badge priority-low">Priorité Basse</span>
                    @endif

                    {{-- Titre --}}
                    <h1>#{{ $ticket['id'] }} - {{ $ticket['titre'] }}</h1>

                    {{-- Description --}}
                    <p class="description">
                        {{ $ticket['description'] }}
                    </p>
                </section>

                <section class="comments-section">
                    <h3>Commentaires</h3>
                    <p>Aucun commentaire pour le moment.</p>
                </section>
            </div>

            <!-- Sidebar -->
            <aside class="ticket-sidebar">
                <div class="info-box">
                    <h3>Informations</h3>

                    <div class="meta-item">
                        <strong>Statut :</strong>
                        @if ($ticket['statut'] === 'A FAIRE')
                            <span class="badge status-todo">À faire</span>
                        @elseif ($ticket['statut'] === 'EN COURS')
                            <span class="badge status-progress">En cours</span>
                        @else
                            <span class="badge status-done">Terminé</span>
                        @endif
                    </div>

                    <div class="meta-item"><strong>Projet :</strong> {{ $ticket['projet'] }}</div>
                    <div class="meta-item"><strong>Assigné à :</strong> {{ $ticket['assigned_to'] }}</div>
                    <div class="meta-item"><strong>Créé le :</strong> {{ $ticket['created_at'] }}</div>
                </div>
            </aside>

        </div>

    </main>
</div>

@endsection