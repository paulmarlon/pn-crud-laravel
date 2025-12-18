@extends('layouts.layout')
@section('content')
<div class="row">
  <section class="content">
    <div class="col-md-8 col-md-offset-2">
      
      {{-- Manejo de Errores --}}
      @if (count($errors) > 0)
      <div class="alert alert-danger">
        <strong>Error!</strong> Revise los campos obligatorios.<br><br>
        <ul>
          @foreach ($errors->all() as $error)
          <li>{{ $error }}</li>
          @endforeach
        </ul>
      </div>
      @endif
      {{-- Mensajes de Éxito --}}
      @if(Session::has('success'))
      <div class="alert alert-info">
        {{Session::get('success')}}
      </div>
      @endif
      <div class="panel panel-default">
        <div class="panel-heading">
          <h3 class="panel-title">Editar Libro</h3> {{-- Cambiado de "Nuevo" a "Editar" para mayor claridad --}}
        </div>
        <div class="panel-body">     
          <div class="table-container">
            {{-- Sintaxis de ruta correcta para 2025 --}}
            <form method="POST" action="{{ route('libro.update', $libro->id) }}" role="form">
              {{ csrf_field() }}
              <input name="_method" type="hidden" value="PUT"> {{-- Usar PUT es el estándar de Resource Controllers --}}
              <div class="row">
                <div class="col-xs-6 col-sm-6 col-md-6">
                  <div class="form-group">
                    <label>Nombre</label>
                    <input type="text" name="nombre" id="nombre" class="form-control input-sm" value="{{$libro->nombre}}">
                  </div>
                </div>
                <div class="col-xs-6 col-sm-6 col-md-6">
                  <div class="form-group">
                    <label>No. Páginas</label>
                    <input type="text" name="npagina" id="npagina" class="form-control input-sm" value="{{$libro->npagina}}">
                  </div>
                </div>
              </div>
              <div class="form-group">
                <label>Resumen</label>
                <textarea name="resumen" class="form-control input-sm" placeholder="Resumen">{{$libro->resumen}}</textarea>
              </div>
              <div class="row">
                <div class="col-xs-6 col-sm-6 col-md-6">
                  <div class="form-group">
                    <label>Edición</label>
                    <input type="text" name="edicion" id="edicion" class="form-control input-sm" value="{{$libro->edicion}}">
                  </div>
                </div>
                <div class="col-xs-6 col-sm-6 col-md-6">
                  <div class="form-group">
                    <label>Precio</label>
                    <input type="text" name="precio" id="precio" class="form-control input-sm" value="{{$libro->precio}}">
                  </div>
                </div>
              </div>
              <div class="form-group">
                <label>Autor</label>
                <textarea name="autor" class="form-control input-sm" placeholder="Autor">{{$libro->autor}}</textarea>
              </div>
              <div class="row">
                <div class="col-xs-12 col-sm-12 col-md-12">
                  <input type="submit" value="Actualizar" class="btn btn-success btn-block">
                  <a href="{{ route('libro.index') }}" class="btn btn-info btn-block">Atrás</a>
                </div> 
              </div>
            </form>
          </div>
        </div>
      </div>
    </div>
  </section>
</div> {{-- <--- SE AGREGÓ ESTE CIERRE DE DIV FALTANTE --}}
@endsection
