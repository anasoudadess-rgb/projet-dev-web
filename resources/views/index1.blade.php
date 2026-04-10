@extends('layout')

@section('title', 'Connexion | TaskMaster')

@section('body-class', 'login-page')

@section('content')

    <main class="login-container">

        <div class="login-card">

            <header class="login-header">
                <img src="{{ asset('logo.png') }}" alt="Logo Entreprise" class="login-logo">
                <h1>Task<span>Master</span></h1>
                <p>Gestion de tickets & projets</p>
            </header>

            <form action="{{ route('projets.index') }}" method="GET" class="login-form">

                <div class="form-group">
                    <label for="email">Adresse Email</label>
                    <input type="email" id="email" name="email" placeholder="nom@entreprise.com" required>
                </div>

                <div class="form-group">
                    <label for="password">Mot de passe</label>
                    <input type="password" id="password" name="password" placeholder="••••••••" required>
                </div>

                <button type="submit" class="btn-submit">Se connecter</button>

                <div class="form-footer">
                    <a href="#">Mot de passe oublié ?</a>
                </div>

                <footer class="login-footer-copyright">
                    <p>&copy; 2026 TaskMaster - Tous droits réservés.</p>
                </footer>

            </form>

        </div>

    </main>

@endsection