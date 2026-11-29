@extends('adminlte::page')

@section('title', 'Documento: ' . $document->name)

@section('content_header')
<div class="row mb-2">
    <div class="col-sm">
        <h1>Detalle del documento</h1>
    </div>
    <div class="col-sm text-right">
        <a href="{{ route('admin.legal.index') }}" class="btn btn-secondary"><i class="fas fa-arrow-left"></i> Volver al listado</a>
        @can('write-admin')
            <a href="{{ route('admin.legal.edit', $document) }}" class="btn btn-warning"><i class="fas fa-pencil-alt"></i> Editar</a>
        @endcan
    </div>
</div>
@stop

@section('content')
    @include('admin.partials.flash')

    <div class="card card-outline card-primary">
        <div class="card-header">
            <h3 class="card-title"><i class="fas fa-file-alt"></i> Datos del documento</h3>
        </div>
        <div class="card-body">
            <dl class="row mb-0">
                <dt class="col-sm-3">Título</dt>
                <dd class="col-sm-9">{{ $document->name }}</dd>

                <dt class="col-sm-3">Slug</dt>
                <dd class="col-sm-9">
                    @if ($document->hasStatusSlug(\App\Models\Status::LEGAL_PUBLISHED))
                        <a href="{{ route('legal.show', $document) }}" target="_blank" rel="noopener noreferrer">
                            <code>{{ $document->slug }}</code>
                            <i class="fas fa-external-link-alt fa-xs ml-1" aria-hidden="true"></i>
                        </a>
                    @else
                        <code>{{ $document->slug }}</code>
                    @endif
                </dd>

                <dt class="col-sm-3">Estado</dt>
                <dd class="col-sm-9">
                    @if ($document->statusRecord)
                        <span class="badge badge-secondary">{{ $document->statusRecord->name }}</span>
                    @else
                        {{ $document->status_id }}
                    @endif
                </dd>

                <dt class="col-sm-3">Autor</dt>
                <dd class="col-sm-9">{{ $document->createdUser?->name ?? '—' }}</dd>

                <dt class="col-sm-3">Creado</dt>
                <dd class="col-sm-9">{{ $document->created_at?->format('d/m/Y H:i') ?? '—' }}</dd>

                <dt class="col-sm-3">Actualizado</dt>
                <dd class="col-sm-9">{{ $document->updated_at?->format('d/m/Y H:i') ?? '—' }}</dd>
            </dl>
        </div>
    </div>

    <div class="card card-outline card-info">
        <div class="card-header">
            <h3 class="card-title"><i class="fas fa-align-left"></i> Contenido</h3>
        </div>
        <div class="card-body">
            {!! $document->content !!}
        </div>
    </div>

    @can('write-admin')
        <form action="{{ route('admin.legal.destroy', $document) }}" method="POST" class="mb-4" onsubmit="return confirm('¿Seguro de que deseas eliminar este documento?');">
            @csrf
            @method('DELETE')
            <button type="submit" class="btn btn-danger"><i class="fas fa-trash"></i> Eliminar</button>
        </form>
    @endcan
@stop
