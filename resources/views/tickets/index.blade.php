@extends('layout')

@section('title', 'Liste des Tickets | TaskMaster')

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
                    <li><a href="{{ route('tickets.index') }}" class="active">Tickets</a></li>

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
            <h2>Tous les Tickets</h2>
            <a href="{{ route('tickets.create') }}" class="btn-primary">+ Nouveau Ticket</a>
        </div>

        <section class="search-bar-container">
            <div class="search-box">
                <input type="text" id="searchInput" placeholder="Rechercher un ticket (ID, titre, projet...)" onkeyup="filterTable()">
                <span class="search-icon">🔍</span>
            </div>

            <div class="filter-box">
                <select id="priorityFilter" onchange="filterTable()">
                    <option value="">Toutes les priorités</option>
                    <option value="HAUTE">Haute</option>
                    <option value="MOYENNE">Moyenne</option>
                    <option value="BASSE">Basse</option>
                </select>
            </div>
        </section>

        <section class="table-container">
            <table class="tickets-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Titre</th>
                        <th>Projet</th>
                        <th>Priorité</th>
                        <th>Statut</th>
                        <th>Action</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach ($tickets as $t)
                        <tr>
                            <td>#{{ $t['id'] }}</td>
                            <td>{{ $t['titre'] }}</td>

         
                            <td>{{ $t->projet->nom ?? 'Projet introuvable' }}</td>

                            <td>
                                @if ($t['priorite'] === 'HAUTE')
                                    <span class="badge priority-high">Haute</span>
                                @elseif ($t['priorite'] === 'MOYENNE')
                                    <span class="badge priority-medium">Moyenne</span>
                                @else
                                    <span class="badge priority-low">Basse</span>
                                @endif
                            </td>

                            <td>
                                @if ($t['statut'] === 'A FAIRE')
                                    <span class="badge status-todo">À faire</span>
                                @elseif ($t['statut'] === 'EN COURS')
                                    <span class="badge status-progress">En cours</span>
                                @else
                                    <span class="badge status-done">Terminé</span>
                                @endif
                            </td>

                            <td>
                                <a href="{{ route('tickets.details', $t['id']) }}" class="btn-view">Détails</a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </section>

    </main>
</div>

<script>
function filterTable() {
    let input = document.getElementById("searchInput").value.toUpperCase();
    let rows = document.querySelector(".tickets-table tbody").getElementsByTagName("tr");

    for (let i = 0; i < rows.length; i++) {
        let textContent = rows[i].textContent.toUpperCase();
        rows[i].style.display = textContent.indexOf(input) > -1 ? "" : "none";
    }
}
</script>

@endsection