<!doctype html>
<html lang="es">
@extends('layouts.app')

@section('title','Recuperar contraseña')

@section('content')
    <h1 class="title">Recuperar contraseña</h1>

    @if(session('status'))
        <div class="alert success">{{ session('status') }}</div>
    @endif

    @if($errors->any())
        <div class="alert error">{{ $errors->first() }}</div>
    @endif

    @if(session('reset_link'))
        <div class="notice">
            <p>Enlace de restablecimiento (no se envió por correo):</p>
            <input type="text" readonly class="input" value="{{ session('reset_link') }}">
            <p class="muted">Guarda el enlace y úsalo inmediatamente. No es seguro mostrar enlaces de restablecimiento en pantalla en producción.</p>
        </div>
    @endif

    <form method="POST" action="{{ route('recuperar-contrasena.enviar') }}" class="form">
        @csrf
        <label class="label">Correo electrónico
            <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus class="input">
        </label>

        <div class="actions">
            <button type="submit" class="btn">Enviar enlace de restablecimiento</button>
            <a class="link" href="{{ route('iniciar-sesion.form') }}">Volver a iniciar sesión</a>
        </div>
    </form>
@endsection
    <p>
        <a href="{{ route('iniciar-sesion.form') }}">Volver a iniciar sesión</a>
    </p>

</body>
</html>
