@extends('adminlte::page')

@section('title', 'Comentario')

@section('content_header')
<div class="row mb-2">
    <div class="col-sm">
        <h1>Detalle del comentario</h1>
    </div>
    <div class="col-sm text-right">
        <a href="{{ route('admin.comments.index') }}" class="btn btn-secondary"><i class="fas fa-arrow-left"></i> Volver al listado</a>
    </div>
</div>
@stop

@section('content')
    @include('admin.partials.flash')

    <div class="card card-outline card-primary">
        <div class="card-body">
            <dl class="row mb-0">
                <dt class="col-sm-3">Post</dt>
                <dd class="col-sm-9">{{ $comment->blog?->name ?? '—' }}</dd>

                <dt class="col-sm-3">Nombre</dt>
                <dd class="col-sm-9">{{ $comment->name }}</dd>

                <dt class="col-sm-3">Correo</dt>
                <dd class="col-sm-9">{{ $comment->email }}</dd>

                <dt class="col-sm-3">Estado</dt>
                <dd class="col-sm-9">{{ $comment->statusRecord?->name ?? '—' }}</dd>

                <dt class="col-sm-3">Creado</dt>
                <dd class="col-sm-9">{{ $comment->created_at?->timezone('Europe/Madrid')->format('d/m/Y H:i') ?? '—' }}</dd>
            </dl>
            <hr>
            <p class="mb-0">{!! nl2br(e($comment->comment)) !!}</p>
        </div>
    </div>

    @can('write-admin')
        <form action="{{ route('admin.comments.destroy', $comment) }}" method="POST" onsubmit="return confirm('¿Seguro de que deseas eliminar este comentario?');">
            @csrf
            @method('DELETE')
            <button type="submit" class="btn btn-danger"><i class="fas fa-trash"></i> Eliminar</button>
        </form>
    @endcan
@stop
