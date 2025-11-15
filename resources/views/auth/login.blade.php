@extends('layouts.app')

@section('title','Iniciar sesión')

@section('content')
    <h1 class="title">Iniciar sesión</h1>

    @if(session('status'))
        <div class="alert success">{{ session('status') }}</div>
    @endif

    @if($errors->any())
        <div class="alert error">{{ $errors->first() }}</div>
    @endif

    <form method="POST" action="{{ route('iniciar-sesion.login') }}" class="form">
        @csrf
        <label class="label">Correo electrónico
            <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus class="input">
        </label>

        <label class="label">Contraseña
            <input id="password" type="password" name="password" required class="input">
        </label>

        <label class="checkbox"><input type="checkbox" name="remember"> Recuérdame</label>

        <div class="actions">
            <button type="submit" class="btn">Entrar</button>
        </div>

        <div style="text-align:center;margin-top:0.75rem">
            <a class="link" href="{{ route('recuperar-contrasena.form') }}">¿Olvidaste tu contraseña?</a>
            <span style="display:block;margin-top:0.5rem"><a class="link" href="{{ route('registrarse.form') }}">¿No tienes cuenta? Regístrate</a></span>
        </div>
    </form>
@endsection
