@extends('layouts.app')

@section('content')
    <div class="page-header">
        <h1>Editar foto</h1>
        <a class="btn btn-ghost" href="{{ route('admin.work-photos.index') }}">
            <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24"><path d="M19 12H5M12 19l-7-7 7-7"/></svg>
            Volver
        </a>
    </div>

    <div class="card" style="max-width:680px;">
        <div style="margin-bottom:24px;">
            <img src="{{ '/storage/'.$photo->image_path }}" alt="{{ $photo->alt }}"
                 style="width:120px; height:120px; object-fit:cover; border-radius:var(--radius); border:1px solid var(--border);">
        </div>

        <form method="POST" action="{{ route('admin.work-photos.update', $photo) }}" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="form-group">
                <label class="label" for="image">Reemplazar imagen (opcional)</label>
                <input class="input" id="image" name="image" type="file" accept="image/*">
                @error('image')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label class="label" for="title">Título (opcional)</label>
                <input class="input" id="title" name="title" type="text" value="{{ old('title', $photo->title) }}">
                @error('title')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label class="label" for="alt">Texto ALT (opcional)</label>
                <input class="input" id="alt" name="alt" type="text" value="{{ old('alt', $photo->alt) }}">
                @error('alt')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label class="label" for="type">Tipo</label>
                <select class="input select" id="type" name="type" required>
                    <option value="work" @selected(old('type', $photo->type) === 'work')>Trabajo / Work</option>
                    <option value="product" @selected(old('type', $photo->type) === 'product')>Producto</option>
                </select>
                @error('type')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-row">
                <div class="form-group" style="flex:1; min-width:200px;">
                    <label class="label" for="sort_order">Orden</label>
                    <input class="input" id="sort_order" name="sort_order" type="number" min="0" value="{{ old('sort_order', $photo->sort_order) }}">
                    @error('sort_order')
                        <div class="error">{{ $message }}</div>
                    @enderror
                </div>
                <div class="form-group" style="flex:1; min-width:200px;">
                    <label class="label" for="is_active">Mostrar en landing</label>
                    <select class="input select" id="is_active" name="is_active">
                        <option value="1" @selected(old('is_active', $photo->is_active ? '1' : '0') === '1')>Sí</option>
                        <option value="0" @selected(old('is_active', $photo->is_active ? '1' : '0') === '0')>No</option>
                    </select>
                    @error('is_active')
                        <div class="error">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div style="margin-top:28px;">
                <button class="btn btn-primary" type="submit">Guardar cambios</button>
            </div>
        </form>
    </div>

    <style>
        .form-group + .form-group { margin-top: 20px; }
        .form-row { display: flex; gap: 16px; flex-wrap: wrap; margin-top: 20px; }
        .form-row .form-group + .form-group { margin-top: 0; }
    </style>
@endsection
