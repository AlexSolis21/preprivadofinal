@extends('layouts.app')

@section('title','Confirmar contraseña')

@section('content')
    <h1 class="title">Confirmar contraseña</h1>

    @if($errors->any())
        <div class="alert error">{{ $errors->first() }}</div>
    @endif

    <form method="POST" action="{{ route('confirmar-contrasena') }}" class="form">
        @csrf

        <label class="label">Contraseña
            <input id="password" name="password" type="password" required autofocus class="input">
        </label>

        <div class="actions">
            <button type="submit" class="btn">Confirmar</button>
        </div>
    </form>
@endsection
