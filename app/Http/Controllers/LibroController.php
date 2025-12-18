<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Libro;

class LibroController extends Controller
{
    /**
     * Mostrar listado del recurso.
     *
     * @return IlluminateHttpResponse
     */
    public function index()
    {
        //
        $libros=Libro::orderBy('id','DESC')->paginate(3);
        return view('Libro.index',compact('libros'));
    }

    /**
     * Mostrar el formulario para crear un nuevo recurso.
     *
     * @return IlluminateHttpResponse
     */
    public function create()
    {
        //
        return view('Libro.create');
    }

    /**
     * Almacenar un recurso recién creado en el almacenamiento.
     *
     * @param  IlluminateHttpRequest  $request
     * @return IlluminateHttpResponse
     */
    public function store(Request $request)
    {
        //
    $request->validate([
    'nombre'  => 'required',
    'resumen' => 'required',
    'npagina' => 'required',
    'edicion' => 'required',
    'autor'   => 'required',
    'precio'  => 'required']);
    Libro::create($request->all());
    return redirect()->route('libro.index')->with('success','Registro creado satisfactoriamente');
    }
    /**
     * Mostrar el recurso especificado.
     *
     * @param  int  $id
     * @return IlluminateHttpResponse
     */
    // En LibroController.php
    public function show(string $id)
    {
        $libro = Libro::findOrFail($id); // Cámbialo a singular
        return view('Libro.show', compact('libro')); // Pasa 'libro'
    }
    /**
     * Mostrar el formulario para editar el recurso especificado.
     * @param  int  $id
     * @return IlluminateHttpResponse
     */
    public function edit(string $id)
    {
        //
        $libro=Libro::find($id);
        return view('Libro.edit',compact('libro'));
    }

    /**
     * Actualice el recurso especificado en el almacenamiento.
     *
     * @param  IlluminateHttpRequest  $request
     * @param  int  $id
     * @return IlluminateHttpResponse
     */
    public function update(Request $request, string $id)
    {
        //
    $request->validate(
        [
            'nombre'  => 'required',
            'resumen' => 'required',
            'npagina' => 'required',
            'edicion' => 'required',
            'autor'   => 'required',
            'precio'  => 'required'
        ]);
        Libro::find($id)->update($request->all());
        return redirect()->route('libro.index')->with('success','Registro actualizado satisfactoriamente');
    }

    /**
     * Elimine el recurso especificado del almacenamiento.
     *
     * @param  int  $id
     * @return IlluminateHttpResponse
     */
    public function destroy(string $id)
    {
        //
        Libro::find($id)->delete();
        return redirect()->route('libro.index')->with('success','Registro eliminado satisfactoriamente');
    }
}
