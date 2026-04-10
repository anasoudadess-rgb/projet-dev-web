@extends('layout')

@section('content')

    <!-- NAVBAR COMPLÈTE (celle que tu m'as envoyée) -->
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
    <!-- FIN NAVBAR -->

    <div class="app-container">
        <main class="main-content">

            <div class="page-title-bar">
                <h2>Créer un projet</h2>
            </div>

            <div class="form-container">

                <form action="{{ route('projets.store') }}" method="POST">
                    @csrf

                    <div class="form-group">
                        <label>Nom du projet</label>
                        <input type="text" name="nom" placeholder="Ex : Refonte du site" required>
                    </div>

                    <div class="form-group">
                        <label>Description</label>
                        <textarea name="description" rows="4" placeholder="Décrivez le projet..." required></textarea>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label>Budget (€)</label>
                            <input type="number" name="budget" min="0" placeholder="Ex : 5000" required>
                        </div>

                        <div class="form-group">
                            <label>Date limite</label>
                            <input type="date" name="deadline" required>
                        </div>
                    </div>

                    <div class="form-actions">
                        <a href="{{ route('projets.index') }}" class="btn-primary" style="background:#64748b;">
                            Annuler
                        </a>

                        <button type="submit" class="btn-primary">
                            Créer le projet
                        </button>
                    </div>

                </form>

            </div>

        </main>
    </div>

@endsection