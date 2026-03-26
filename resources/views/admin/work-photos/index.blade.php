@extends('layouts.app')

@section('content')
    <div class="row" style="justify-content: space-between; margin-bottom: 16px;">
        <div>
            <h1 style="margin:0;">Mis trabajos</h1>
            <div class="muted" style="margin-top:6px;">Administrá las fotos que consume la landing.</div>
        </div>
        <a class="btn" href="{{ route('admin.work-photos.create') }}">Subir foto</a>
    </div>

    <div class="card">
        @if($photos->isEmpty())
            <p class="muted" style="margin:0;">Todavía no hay fotos cargadas.</p>
        @else
            <table>
                <thead>
                    <tr>
                        <th>Foto</th>
                        <th>Orden</th>
                        <th>Estado</th>
                        <th>Título</th>
                        <th style="width: 220px;">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                @foreach($photos as $photo)
                    <tr>
                        <td>
                            <img src="{{ '/storage/'.$photo->image_path }}" alt="" style="width: 80px; height: 80px; object-fit: cover; border-radius: 10px; border: 1px solid #232327;">
                        </td>
                        <td>{{ $photo->sort_order }}</td>
                        <td>
                            @if($photo->is_active)
                                <span class="badge badge-on">Activa</span>
                            @else
                                <span class="badge">Oculta</span>
                            @endif
                        </td>
                        <td>{{ $photo->title ?? '—' }}</td>
                        <td>
                            <div class="row" style="justify-content: flex-end;">
                                <a class="btn btn-secondary" href="{{ route('admin.work-photos.edit', $photo) }}">Editar</a>
                                <form method="POST" action="{{ route('admin.work-photos.destroy', $photo) }}" onsubmit="return confirm('¿Eliminar esta foto?');">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn" type="submit">Eliminar</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        @endif
    </div>
@endsection
