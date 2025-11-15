@extends('layouts.app')

@section('title','Registrar Cliente')

@section('content')
    <h1 class="title">Registrar Cliente</h1>

    @if(session('status'))
        <div class="alert success">{{ session('status') }}</div>
    @endif

    @if($errors->any())
        <div class="alert error">{{ $errors->first() }}</div>
    @endif

    <form method="POST" action="{{ route('clientes.registrar.store') }}" class="form">
        @csrf

        <label class="label">Nombre
            <input type="text" name="first_name" value="{{ old('first_name') }}" required class="input">
        </label>

        <label class="label">Apellido
            <input type="text" name="last_name" value="{{ old('last_name') }}" required class="input">
        </label>

        <label class="label">Correo electrónico
            <input type="email" name="email" value="{{ old('email') }}" required class="input">
        </label>

        <label class="label">Teléfono
            <input type="text" name="phone" value="{{ old('phone') }}" class="input">
        </label>

        <label class="label">Fecha de nacimiento
            <input type="date" name="birth_date" value="{{ old('birth_date') }}" class="input">
        </label>

        <label class="label">Dirección
            <textarea name="address" class="input" rows="3">{{ old('address') }}</textarea>
        </label>

        <div class="actions">
            <button type="submit" class="btn">Registrar Cliente</button>
        </div>
    </form>

@endsection
