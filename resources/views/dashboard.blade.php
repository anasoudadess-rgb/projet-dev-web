@extends('layout')

@section('title', 'Tableau de Bord | TaskMaster')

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
                    <li><a href="{{ route('dashboard') }}" class="active">Tableau de bord</a></li>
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
            <h2>Vue d'ensemble</h2>
        </div>

        <!-- 📊 STATISTIQUES DYNAMIQUES -->
        <section class="dashboard-stats">

            <div class="stat-card">
                <h4>Projets Actifs</h4>
                <div class="stat-number">{{ $projetsCount }}</div>
            </div>

            <div class="stat-card">
                <h4>Tickets Ouverts</h4>
                <div class="stat-number">{{ $ticketsCount }}</div>
            </div>

            <div class="stat-card">
                <h4>Urgents</h4>
                <div class="stat-number">{{ $urgentCount }}</div>
            </div>

            <div class="stat-card">
                <h4>Membres</h4>
                <div class="stat-number">{{ $membresCount }}</div>
            </div>

        </section>

        <!-- 🕒 ACTIVITÉ RÉCENTE DYNAMIQUE -->
        <section class="recent-activity-section">
            <h3>Activité Récente</h3>

            <div class="activity-container">
                <ul class="activity-list">

                    @forelse ($recentActivity as $a)
                        <li>
                            <span class="activity-icon"></span>

                            <p>
                                <strong>{{ $a->titre }}</strong>
                                a été créé sur le projet
                                <em>{{ $a->projet->nom ?? 'Projet supprimé' }}</em>
                            </p>

                            <span class="activity-time">
                                {{ $a->created_at->diffForHumans() }}
                            </span>
                        </li>
                    @empty
                        <li>Aucune activité récente.</li>
                    @endforelse

                </ul>
            </div>
        </section>

    </main>
</div>

@endsections