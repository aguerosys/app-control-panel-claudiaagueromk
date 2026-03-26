@extends('layouts.app')

@section('content')
    <div class="row" style="justify-content: space-between; margin-bottom: 16px;">
        <h1 style="margin:0;">Subir foto</h1>
        <a class="btn btn-secondary" href="{{ route('admin.work-photos.index') }}">Volver</a>
    </div>

    <div class="card" style="max-width: 700px;">
        <form method="POST" action="{{ route('admin.work-photos.store') }}" enctype="multipart/form-data">
            @csrf

            <div>
                <label class="label" for="image">Imagen (JPG/PNG/WebP)</label>
                <input class="input" id="image" name="image" type="file" accept="image/*" required>
                @error('image')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <div style="margin-top: 14px;">
                <label class="label" for="title">Título (opcional)</label>
                <input class="input" id="title" name="title" type="text" value="{{ old('title') }}">
                @error('title')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <div style="margin-top: 14px;">
                <label class="label" for="alt">Texto ALT (opcional)</label>
                <input class="input" id="alt" name="alt" type="text" value="{{ old('alt') }}">
                @error('alt')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <div class="row" style="margin-top: 14px;">
                <div style="flex: 1; min-width: 220px;">
                    <label class="label" for="sort_order">Orden</label>
                    <input class="input" id="sort_order" name="sort_order" type="number" min="0" value="{{ old('sort_order', 0) }}">
                    @error('sort_order')
                        <div class="error">{{ $message }}</div>
                    @enderror
                </div>
                <div style="flex: 1; min-width: 220px;">
                    <label class="label" for="is_active">Mostrar en landing</label>
                    <select class="input" id="is_active" name="is_active">
                        <option value="1" @selected(old('is_active', '1') === '1')>Sí</option>
                        <option value="0" @selected(old('is_active') === '0')>No</option>
                    </select>
                    @error('is_active')
                        <div class="error">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div style="margin-top: 18px;">
                <button class="btn" type="submit">Guardar</button>
            </div>
        </form>
    </div>
@endsection
