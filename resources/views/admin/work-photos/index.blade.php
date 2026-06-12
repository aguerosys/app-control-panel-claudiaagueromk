@extends('layouts.app')

@section('content')
    <div class="page-header">
        <div>
            <h1>Mis trabajos</h1>
            <p class="subtitle">Administrá las fotos que consume la landing.</p>
        </div>
        <a class="btn btn-primary" href="{{ route('admin.work-photos.create') }}">
            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24"><path d="M12 5v14M5 12h14"/></svg>
            Subir foto
        </a>
    </div>

    @if($photos->isEmpty())
        <div class="card" style="text-align:center; padding:48px 24px;">
            <p class="muted">Todavía no hay fotos cargadas.</p>
        </div>
    @else
        {{-- ── Desktop: tabla ────────────────────────── --}}
        <div class="card photos-table-card">
            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>Foto</th>
                            <th>Título</th>
                            <th>Tipo</th>
                            <th>Orden</th>
                            <th>Estado</th>
                            <th style="text-align:right;">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                    @foreach($photos as $photo)
                        <tr>
                            <td>
                                <img src="{{ '/storage/'.$photo->image_path }}" alt="{{ $photo->alt }}"
                                     style="width:64px; height:64px; object-fit:cover; border-radius:var(--radius-sm); border:1px solid var(--border);">
                            </td>
                            <td>{{ $photo->title ?? '—' }}</td>
                            <td>{{ $photo->type === 'product' ? 'Producto' : 'Trabajo' }}</td>
                            <td>{{ $photo->sort_order }}</td>
                            <td>
                                @if($photo->is_active)
                                    <span class="badge badge-on">Activa</span>
                                @else
                                    <span class="badge">Oculta</span>
                                @endif
                            </td>
                            <td>
                                <div class="row" style="justify-content:flex-end;">
                                    <a class="btn btn-ghost" href="{{ route('admin.work-photos.edit', $photo) }}">Editar</a>
                                    <form method="POST" action="{{ route('admin.work-photos.destroy', $photo) }}" onsubmit="return confirm('¿Eliminar esta foto?');">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn btn-danger" type="submit">Eliminar</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        {{-- ── Mobile: cards grid ────────────────────── --}}
        <div class="photos-grid">
            @foreach($photos as $photo)
                <div class="card photo-card">
                    <img src="{{ '/storage/'.$photo->image_path }}" alt="{{ $photo->alt }}" class="photo-card-img">
                    <div class="photo-card-body">
                        <div class="photo-card-top">
                            <span style="font-weight:500;">{{ $photo->title ?? '—' }}</span>
                            @if($photo->is_active)
                                <span class="badge badge-on">Activa</span>
                            @else
                                <span class="badge">Oculta</span>
                            @endif
                        </div>
                        <span class="muted" style="font-size:13px;">Orden: {{ $photo->sort_order }}</span>
                        <span class="muted" style="font-size:13px;">Tipo: {{ $photo->type === 'product' ? 'Producto' : 'Trabajo' }}</span>
                        <div class="photo-card-actions">
                            <a class="btn btn-ghost" href="{{ route('admin.work-photos.edit', $photo) }}">Editar</a>
                            <form method="POST" action="{{ route('admin.work-photos.destroy', $photo) }}" onsubmit="return confirm('¿Eliminar esta foto?');">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-danger" type="submit">Eliminar</button>
                            </form>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @endif

    <style>
        /* Show table on desktop, grid on mobile */
        .photos-grid       { display: none; }
        .photos-table-card { display: block; }

        @media (max-width: 768px) {
            .photos-table-card { display: none; }
            .photos-grid {
                display: grid;
                grid-template-columns: repeat(auto-fill, minmax(260px, 1fr));
                gap: 16px;
            }
        }

        .photo-card {
            padding: 0;
            overflow: hidden;
            display: flex;
            flex-direction: column;
        }

        .photo-card-img {
            width: 100%;
            aspect-ratio: 4/3;
            object-fit: cover;
            border-bottom: 1px solid var(--border);
        }

        .photo-card-body {
            padding: 16px;
            display: flex;
            flex-direction: column;
            gap: 8px;
        }

        .photo-card-top {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 8px;
        }

        .photo-card-actions {
            display: flex;
            gap: 8px;
            margin-top: 4px;
        }
    </style>
@endsection
