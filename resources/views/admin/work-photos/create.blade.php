@extends('layouts.app')

@section('content')
    <div class="page-header">
        <h1>Subir foto</h1>
        <a class="btn btn-ghost" href="{{ route('admin.work-photos.index') }}">
            <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24"><path d="M19 12H5M12 19l-7-7 7-7"/></svg>
            Volver
        </a>
    </div>

    <div class="card" style="max-width:680px;">
        <form method="POST" action="{{ route('admin.work-photos.store') }}" enctype="multipart/form-data">
            @csrf

            <div class="form-group">
                <label class="label" for="image">Imagen (JPG / PNG / WebP)</label>
                <input class="input" id="image" name="image" type="file" accept="image/*" required>
                @error('image')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label class="label" for="title">Título (opcional)</label>
                <input class="input" id="title" name="title" type="text" value="{{ old('title') }}">
                @error('title')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label class="label" for="alt">Texto ALT (opcional)</label>
                <input class="input" id="alt" name="alt" type="text" value="{{ old('alt') }}">
                @error('alt')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label class="label" for="type">Tipo</label>
                <select class="input select" id="type" name="type" required>
                    <option value="work" @selected(old('type', 'work') === 'work')>Trabajo / Work</option>
                    <option value="product" @selected(old('type') === 'product')>Producto</option>
                </select>
                @error('type')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-row">
                <div class="form-group" style="flex:1; min-width:200px;">
                    <label class="label" for="sort_order">Orden</label>
                    <input class="input" id="sort_order" name="sort_order" type="number" min="0" value="{{ old('sort_order', 0) }}">
                    @error('sort_order')
                        <div class="error">{{ $message }}</div>
                    @enderror
                </div>
                <div class="form-group" style="flex:1; min-width:200px;">
                    <label class="label" for="is_active">Mostrar en landing</label>
                    <select class="input select" id="is_active" name="is_active">
                        <option value="1" @selected(old('is_active', '1') === '1')>Sí</option>
                        <option value="0" @selected(old('is_active') === '0')>No</option>
                    </select>
                    @error('is_active')
                        <div class="error">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div style="margin-top:28px;">
                <button class="btn btn-primary" type="submit">Guardar</button>
            </div>
        </form>
    </div>

    <style>
        .form-group + .form-group { margin-top: 20px; }
        .form-row { display: flex; gap: 16px; flex-wrap: wrap; margin-top: 20px; }
        .form-row .form-group + .form-group { margin-top: 0; }
    </style>
@endsection
