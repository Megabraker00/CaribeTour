@extends('admin.list_template')

@section('title', 'Comentarios')

@section('content_header')
<div class="row mb-2">
    <div class="col-sm">
        <h1>Comentarios del blog</h1>
    </div>
    <div class="col-sm text-right">
        @can('write-admin')
            <a href="{{ route('admin.comments.create') }}" class="btn btn-info">Nuevo</a>
        @endcan
    </div>
</div>
@stop

@section('content')
    @include('admin.partials.flash')

    <div class="card">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-striped table-hover" id="the_table" style="width:99%">
                    <caption>Lista de comentarios</caption>
                    <thead>
                        <tr>
                            <th scope="col">ID</th>
                            <th scope="col">Post</th>
                            <th scope="col">Nombre</th>
                            <th scope="col">Correo</th>
                            <th scope="col">Comentario</th>
                            <th scope="col">Estado</th>
                            <th nowrap></th>
                        </tr>
                    </thead>
                    <tfoot>
                        <tr>
                            <th scope="col">ID</th>
                            <th scope="col">Post</th>
                            <th scope="col">Nombre</th>
                            <th scope="col">Correo</th>
                            <th scope="col">Comentario</th>
                            <th scope="col">Estado</th>
                            <th nowrap></th>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>
    </div>
@stop

@section('custom-js')
<script>
    $(document).ready(function() {
        const canWrite = @json(auth()->user()?->can('write-admin'));
        const csrf = @json(csrf_token());
        let properties = dtProperties()
        properties.ajax = "{{ route('api.datatable.comments') }}"
        properties.columns = [
            {data: 'id'},
            {data: 'blog_name'},
            {data: 'name'},
            {data: 'email'},
            {data: 'excerpt'},
            {
                data: 'status_name',
                render: (data) => data ? '<span class="badge badge-secondary">' + data + '</span>' : '—',
            },
            {
                data: null,
                orderable: false,
                searchable: false,
                render: function(data, type, row) {
                    let showUrl = "{{ url('admin/comentarios') }}/" + row.id;
                    let buttons = '<div class="btn-group" role="group">' +
                        '<a role="button" class="btn btn-sm btn-info" href="' + showUrl + '" title="Más Información">Más Info</a>';
                    if (canWrite && row.status_slug !== 'published') {
                        buttons += '<button type="submit" class="btn btn-sm btn-success" form="publish-comment-' + row.id + '" title="Publicar">Publicar</button>';
                    }
                    if (canWrite) {
                        buttons += '<button type="submit" class="btn btn-sm btn-danger" form="delete-comment-' + row.id + '" title="Eliminar">Eliminar</button>';
                    }
                    buttons += '</div>';
                    if (canWrite && row.status_slug !== 'published') {
                        buttons += '<form id="publish-comment-' + row.id + '" action="' + showUrl + '/publicar" method="POST" class="d-none" onsubmit="return confirm(\'¿Publicar este comentario en el blog?\');">' +
                            '<input type="hidden" name="_token" value="' + csrf + '">' +
                            '</form>';
                    }
                    if (canWrite) {
                        buttons += '<form id="delete-comment-' + row.id + '" action="' + showUrl + '" method="POST" class="d-none" onsubmit="return confirm(\'¿Seguro de que deseas eliminar este comentario?\');">' +
                            '<input type="hidden" name="_token" value="' + csrf + '">' +
                            '<input type="hidden" name="_method" value="DELETE">' +
                            '</form>';
                    }
                    return buttons;
                }
            }
        ]
        properties.columnDefs = [
            {targets: [-1], orderable: false, searchable: false, className: 'text-nowrap'},
        ]

        $('#the_table').DataTable(properties)
    });
</script>
@stop
