@extends('layouts.admin-auth')

@section('title', 'Connexion Administrateur')

@section('content')
<div class="login-card">
    <div class="login-header">
        <img src="{{ asset('images/logo/logo.png') }}" alt="UPMSC Logo">
        <h1>Administration UPMSC</h1>
        <p class="text-muted">Connectez-vous pour accéder au tableau de bord</p>
    </div>

    <form method="POST" action="{{ route('admin.login') }}">
        @csrf

        <div class="mb-3">
            <input id="email"
                   type="email"
                   class="form-control @error('email') is-invalid @enderror"
                   name="email"
                   value="{{ old('email') }}"
                   required
                   autocomplete="email"
                   placeholder="Adresse email"
                   autofocus>

            @error('email')
                <span class="invalid-feedback" role="alert">
                    <strong>{{ $message }}</strong>
                </span>
            @enderror
        </div>

        <div class="mb-4">
            <input id="password"
                   type="password"
                   class="form-control @error('password') is-invalid @enderror"
                   name="password"
                   required
                   autocomplete="current-password"
                   placeholder="Mot de passe">

            @error('password')
                <span class="invalid-feedback" role="alert">
                    <strong>{{ $message }}</strong>
                </span>
            @enderror
        </div>

        <button type="submit" class="btn btn-login">
            Se connecter
        </button>

        @if(session('error'))
            <div class="alert alert-danger mt-3" role="alert">
                {{ session('error') }}
            </div>
        @endif
    </form>
</div>
@endsection
