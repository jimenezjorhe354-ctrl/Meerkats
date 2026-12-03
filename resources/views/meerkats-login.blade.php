@extends('meerkats-formulario')
@section('titulo', 'Iniciar sesión')
@section('contenido')
    <h1>Iniciar sesión</h1>
    <form method="POST" action="{{ route('login') }}">
        @csrf
        <p><label>Usuario <input name="user" value="{{ old('user') }}" required maxlength="50" autocomplete="username"></label></p>
        <p><label>Contraseña <input name="password" type="password" required autocomplete="current-password"></label></p>
        <button class="boton boton-principal">Entrar</button>
    </form>
@endsection
