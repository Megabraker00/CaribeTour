@extends('admin.list_template')

@section('title', 'Suscriptores')

@section('content_header')
<div class="row mb-2">
    <div class="col-sm">
        <h1>Suscriptores</h1>
    </div>
</div>
@stop

@section('content')
    <div class="card">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-striped table-hover" id="the_table" style="width:99%">
                    <caption>Lista de suscriptores</caption>
                    <thead>
                        <tr>
                            <th scope="col">ID</th>
                            <th scope="col">Nombre</th>
                            <th scope="col">Correo</th>
                            <th scope="col">Estado</th>
                            <th scope="col">Alta</th>
                        </tr>
                    </thead>
                    <tfoot>
                        <tr>
                            <th scope="col">ID</th>
                            <th scope="col">Nombre</th>
                            <th scope="col">Correo</th>
                            <th scope="col">Estado</th>
                            <th scope="col">Alta</th>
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
        let properties = dtProperties()
        properties.ajax = "{{ route('api.datatable.subscribers') }}"
        properties.columns = [
            {data: 'id'},
            {data: 'name'},
            {data: 'email'},
            {
                data: 'status_name',
                render: (data) => data ? '<span class="badge badge-secondary">' + data + '</span>' : '—',
            },
            {data: 'joined_on'},
        ]

        $('#the_table').DataTable(properties)
    });
</script>
@stop
