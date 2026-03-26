@extends('layouts.app')

@section('content')
    <div class="card" style="max-width: 520px; margin: 0 auto;">
        <h1 style="margin-top:0;">Ingresar</h1>

        <form method="POST" action="{{ url('/login') }}">
            @csrf

            <div style="margin-top: 14px;">
                <label class="label" for="email">Email</label>
                <input class="input" id="email" name="email" type="email" value="{{ old('email') }}" required autofocus>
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

            <div class="row" style="margin-top: 14px; justify-content: space-between;">
                <label class="muted" style="display:flex; gap: 8px; align-items:center;">
                    <input name="remember" type="checkbox" value="1"> Recordarme
                </label>
                <a class="muted" href="{{ route('register') }}">Crear cuenta</a>
            </div>

            <div style="margin-top: 18px;">
                <button class="btn" type="submit" style="width:100%;">Entrar</button>
            </div>
        </form>
    </div>
@endsection
