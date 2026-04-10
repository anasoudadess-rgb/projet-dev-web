@extends('layout')

@section('title', 'Créer un Ticket | TaskMaster')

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
                <h2>Créer un nouveau ticket</h2>
            </div>

            <section class="form-container">

                <form action="{{ route('tickets.store') }}" method="POST" class="creation-form">
                    @csrf

                    <div class="form-group">
                        <label for="title">Titre du ticket / projet</label>
                        <input type="text" id="title" name="titre" placeholder="Titre" required>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label for="project">Projet lié</label>
                            <select id="project" name="projet_id" required>
                                @foreach($projets as $p)
                                    <option value="{{ $p->id }}">{{ $p->nom }}</option>
                                @endforeach
                            </select>
                        </div>


                        <div class="form-group">
                            <label for="priority">Priorité</label>
                            <select id="priority" name="priorite">
                                <option value="BASSE">Basse</option>
                                <option value="MOYENNE">Moyenne</option>
                                <option value="HAUTE">Haute</option>
                            </select>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="desc">Description du problème</label>
                        <textarea id="desc" name="description" rows="6" placeholder="Expliquez ici les détails"
                            required></textarea>
                    </div>

                    <div class="form-actions">
                        <a href="{{ route('tickets.index') }}" class="btn-outline">Annuler</a>
                        <button type="submit" class="btn-primary">Enregistrer le ticket</button>
                    </div>

                </form>

            </section>

        </main>
    </div>

@endsection