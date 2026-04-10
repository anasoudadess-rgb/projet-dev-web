@extends('layout')

@section('title', 'Liste des Projets | TaskMaster')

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
                        <li><a href="{{ route('projets.index') }}" class="active">Projets</a></li>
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
                <h2>Mes Projets</h2>
                <a href="{{ route('projets.create') }}" class="btn-primary">+ Nouveau Projet</a>
            </div>

            <section class="projects-grid">

                @if (count($projets) === 0)
                    <p>Aucun projet pour le moment.</p>
                @endif

                @foreach ($projets as $p)
                    <div class="project-card">

                        <div class="project-status status-active">En cours</div>

                        <h3>{{ $p['nom'] }}</h3>

                        <p>{{ $p['description'] }}</p>

                        <div class="project-meta">
                            <span>Budget : {{ $p['budget'] }}</span>
                            <span>Échéance : {{ $p['deadline'] }}</span>
                        </div>

                        <div class="project-actions">
                            <a href="{{ route('tickets.index') }}" class="btn-view">Voir les tickets</a>

                            <form action="{{ route('projets.destroy', $p->id) }}" method="POST" style="display:inline;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn-delete">Supprimer</button>
                            </form>
                        </div>


                    </div>
                @endforeach

            </section>

        </main>
    </div>

@endsection