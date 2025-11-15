@extends('layouts.app')

@section('title','Editar Cliente')

@section('content')
    <h1 class="title">Editar Cliente</h1>

    @if($errors->any())
        <div class="alert error">{{ $errors->first() }}</div>
    @endif

    <form method="POST" action="{{ route('clientes.editar.update', $client) }}" class="form">
        @csrf
        @method('PUT')

        <label class="label">Nombre
            <input type="text" name="first_name" value="{{ old('first_name', $client->first_name) }}" required class="input">
        </label>

        <label class="label">Apellido
            <input type="text" name="last_name" value="{{ old('last_name', $client->last_name) }}" required class="input">
        </label>

        <label class="label">Correo electrónico
            <input type="email" name="email" value="{{ old('email', $client->email) }}" required class="input">
        </label>

        <label class="label">Teléfono
            <input type="text" name="phone" value="{{ old('phone', $client->phone) }}" class="input">
        </label>

        <label class="label">Fecha de nacimiento
            <input type="date" name="birth_date" value="{{ old('birth_date', optional($client->birth_date)->format('Y-m-d')) }}" class="input">
        </label>

        <label class="label">Dirección
            <textarea name="address" class="input" rows="3">{{ old('address', $client->address) }}</textarea>
        </label>

        <div class="actions">
            <button type="submit" class="btn">Actualizar Cliente</button>
        </div>
    </form>

@endsection
