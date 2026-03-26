@extends('layouts.app')

@section('content')
    <div class="card" style="max-width: 520px; margin: 0 auto;">
        <h1 style="margin-top:0;">Crear cuenta</h1>

        <form method="POST" action="{{ url('/register') }}">
            @csrf

            <div style="margin-top: 14px;">
                <label class="label" for="name">Nombre</label>
                <input class="input" id="name" name="name" type="text" value="{{ old('name') }}" required autofocus>
                @error('name')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <div style="margin-top: 14px;">
                <label class="label" for="email">Email</label>
                <input class="input" id="email" name="email" type="email" value="{{ old('email') }}" required>
                @error('email')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <div style="margin-top: 14px;">
                <label class="label" for="password">Contraseña</label>
                <input class="input" id="password" name="password" type="password" required>
                @error('password')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <div style="margin-top: 14px;">
                <label class="label" for="password_confirmation">Repetir contraseña</label>
                <input class="input" id="password_confirmation" name="password_confirmation" type="password" required>
            </div>

            <div class="row" style="margin-top: 14px; justify-content: space-between;">
                <a class="muted" href="{{ route('login') }}">Ya tengo cuenta</a>
            </div>

            <div style="margin-top: 18px;">
                <button class="btn" type="submit" style="width:100%;">Crear y entrar</button>
            </div>
        </form>
    </div>
@endsection
