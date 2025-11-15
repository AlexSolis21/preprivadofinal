@extends('layouts.app')

@section('title','Restablecer contraseña')

@section('content')
    <h1 class="title">Restablecer contraseña</h1>

    @if($errors->any())
        <div class="alert error">{{ $errors->first() }}</div>
    @endif

    <form method="POST" action="{{ route('restablecer-contrasena') }}" class="form">
        @csrf

        <input type="hidden" name="token" value="{{ $token }}">

        <label class="label">Correo electrónico
            <input id="email" type="email" name="email" value="{{ $email ?? old('email') }}" required autofocus class="input">
        </label>

        <label class="label">Nueva contraseña
            <input id="password" type="password" name="password" required class="input">
        </label>

        <label class="label">Confirmar contraseña
            <input id="password_confirmation" type="password" name="password_confirmation" required class="input">
        </label>

        <div class="actions">
            <button type="submit" class="btn">Restablecer contraseña</button>
        </div>
    </form>
@endsection
