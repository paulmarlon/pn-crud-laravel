@extends('layouts.layout')

@section('content')
<div class="row">
    <section class="content">
        <div class="col-md-8 col-md-offset-2">
            <div class="panel panel-default">
                <div class="panel-heading">
                    <h3 class="panel-title">Detalles del Libro</h3>
                </div>
                <div class="panel-body">
                    <div class="table-container">
                        <table class="table table-bordered">
                            <tr>
                                <th>Nombre</th>
                                <td>{{ $libro->nombre }}</td>
                            </tr>
                            <tr>
                                <th>Resumen</th>
                                <td>{{ $libro->resumen }}</td>
                            </tr>
                            <tr>
                                <th>Nº de Páginas</th>
                                <td>{{ $libro->npagina }}</td>
                            </tr>
                            <tr>
                                <th>Edición</th>
                                <td>{{ $libro->edicion }}</td>
                            </tr>
                            <tr>
                                <th>Autor</th>
                                <td>{{ $libro->autor }}</td>
                            </tr>
                            <tr>
                                <th>Precio</th>
                                <td>${{ number_format($libro->precio, 2) }}</td>
                            </tr>
                        </table>
                        
                        <div class="row">
                            <div class="col-xs-12">
                                <a href="{{ route('libro.index') }}" class="btn btn-info btn-block">Volver al listado</a>
                                <a href="{{ route('libro.edit', $libro->id) }}" class="btn btn-primary btn-block">Editar este libro</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>
@endsection
