@extends('layouts.app')

@section('title','Registrarse')

@section('content')
    <h1 class="title">Crear cuenta</h1>

    @if($errors->any())
        <div class="alert error">{{ $errors->first() }}</div>
    @endif

    <form method="POST" action="{{ route('registrarse.registrar') }}" class="form">
        @csrf

        <label class="label">Nombre
            <input type="text" name="name" value="{{ old('name') }}" required class="input">
        </label>

        <label class="label">Correo electrónico
            <input type="email" name="email" value="{{ old('email') }}" required class="input">
        </label>

        <label class="label">Contraseña
            <input type="password" name="password" required class="input">
        </label>

        <label class="label">Confirmar contraseña
            <input type="password" name="password_confirmation" required class="input">
        </label>

        <div class="actions">
            <button type="submit" class="btn">Crear cuenta</button>
        </div>
    </form>

    <p style="text-align:center;margin-top:0.75rem"><a class="link" href="{{ route('iniciar-sesion.form') }}">¿Ya tienes cuenta? Inicia sesión</a></p>
@endsection
