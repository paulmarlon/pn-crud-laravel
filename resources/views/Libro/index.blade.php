@extends('layouts.layout')
@section('content')
<div class="row">
  <section class="content">
    <div class="col-md-8 col-md-offset-2">
      <div class="panel panel-default">
        <div class="panel-body">
          <div class="pull-left"><h3>Lista Libros</h3></div>
          <div class="pull-right">
            <div class="btn-group">
              <a href="{{ route('libro.create') }}" class="btn btn-info">Añadir Libro</a>
            </div>
          </div>
          <div class="table-container">
            <table id="mytable" class="table table-bordred table-striped">
             <thead>
               <th>Nombre</th>
               <th>Resumen</th>
               <th>No. Páginas</th>
               <th>Edicion</th>
               <th>Autor</th>
               <th>Precio</th>
               <th>Ver</th>
               <th>Editar</th>
               <th>Eliminar</th>
             </thead>
             <tbody>
              @if($libros->count())  
                @foreach($libros as $libro)  
                <tr>
                  <td>{{$libro->nombre}}</td>
                  <td>{{$libro->resumen}}</td>
                  <td>{{$libro->npagina}}</td>
                  <td>{{$libro->edicion}}</td>
                  <td>{{$libro->autor}}</td>
                  <td>{{$libro->precio}}</td>
                  
                  <td>
                    <!-- Botón Show (Ver) -->
                    <a class="btn btn-info btn-xs" href="{{ route('libro.show', $libro->id) }}">
                      <span class="glyphicon glyphicon-eye-open"></span>
                    </a>
                  </td>

                  <td>
                    <!-- Botón Editar -->
                    <a class="btn btn-primary btn-xs" href="{{ route('libro.edit', $libro->id) }}">
                      <span class="glyphicon glyphicon-pencil"></span>
                    </a>
                  </td>
                  
                  <td>
                    <!-- Formulario Eliminar -->
                    <form action="{{ route('libro.destroy', $libro->id) }}" method="post">
                      {{ csrf_field() }}
                      <input name="_method" type="hidden" value="DELETE">
                      <button class="btn btn-danger btn-xs" type="submit" onclick="return confirm('¿Desea eliminar este registro?')">
                        <span class="glyphicon glyphicon-trash"></span>
                      </button>
                    </form>
                  </td>
                </tr>
                @endforeach 
              @else
                <tr>
                  <td colspan="9">No hay registros disponibles.</td> <!-- Se cambió colspan a 9 -->
                </tr>
              @endif
            </tbody>
          </table>
        </div>
      </div>
      <!-- Paginación -->
      {{ $libros->links() }}
    </div>
  </div>
</section>
@endsection
