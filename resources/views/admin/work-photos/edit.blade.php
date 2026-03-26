@extends('layouts.app')

@section('content')
    <div class="row" style="justify-content: space-between; margin-bottom: 16px;">
        <h1 style="margin:0;">Editar foto</h1>
        <a class="btn btn-secondary" href="{{ route('admin.work-photos.index') }}">Volver</a>
    </div>

    <div class="card" style="max-width: 700px;">
        <div style="margin-bottom: 14px;">
            <img src="{{ '/storage/'.$photo->image_path }}" alt="" style="width: 140px; height: 140px; object-fit: cover; border-radius: 12px; border: 1px solid #232327;">
        </div>

        <form method="POST" action="{{ route('admin.work-photos.update', $photo) }}" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div>
                <label class="label" for="image">Reemplazar imagen (opcional)</label>
                <input class="input" id="image" name="image" type="file" accept="image/*">
                @error('image')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <div style="margin-top: 14px;">
                <label class="label" for="title">Título (opcional)</label>
                <input class="input" id="title" name="title" type="text" value="{{ old('title', $photo->title) }}">
                @error('title')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <div style="margin-top: 14px;">
                <label class="label" for="alt">Texto ALT (opcional)</label>
                <input class="input" id="alt" name="alt" type="text" value="{{ old('alt', $photo->alt) }}">
                @error('alt')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <div class="row" style="margin-top: 14px;">
                <div style="flex: 1; min-width: 220px;">
                    <label class="label" for="sort_order">Orden</label>
                    <input class="input" id="sort_order" name="sort_order" type="number" min="0" value="{{ old('sort_order', $photo->sort_order) }}">
                    @error('sort_order')
                        <div class="error">{{ $message }}</div>
                    @enderror
                </div>
                <div style="flex: 1; min-width: 220px;">
                    <label class="label" for="is_active">Mostrar en landing</label>
                    <select class="input" id="is_active" name="is_active">
                        <option value="1" @selected(old('is_active', $photo->is_active ? '1' : '0') === '1')>Sí</option>
                        <option value="0" @selected(old('is_active', $photo->is_active ? '1' : '0') === '0')>No</option>
                    </select>
                    @error('is_active')
                        <div class="error">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div style="margin-top: 18px;">
                <button class="btn" type="submit">Guardar cambios</button>
            </div>
        </form>
    </div>
@endsection
