<?php

namespace App\Http\Controllers;

use App\Models\producto;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProductoController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $listado['productos'] = producto::paginate(10);
        return view('productos.index', $listado);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view ('productos.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
        //
        $datosProducto = request()->except('_token');
        if ($request->hasFile('Foto')){
            $datosProducto['Foto']=$request->file('Foto')->store('uploads','public');
        }
        producto::insert($datosProducto);
        // return response()->json($datosProducto);
        return redirect('productos')->with('mensaje','Registro ingresado con exito');
    }

    /**
     * Display the specified resource.
     */
    public function show(producto $producto)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        //
        $producto= producto::findOrfail($id);
        return view('productos.update', compact('producto'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        //
        $datos = request()->except(['_token','_method']);

        if ($request->hasFile('Foto')){
            $datos['Foto']=$request->file('Foto')->store('uploads','public');
        }
        
        producto::where('id','=',$id)->update($datos);
        $producto = producto::findOrfail($id);
        return view('productos.update', compact('producto'));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id) {
            //
            $producto = producto::findOrfail($id);
            if(Storage::delete('public/'.$producto->Foto)){
                producto::destroy($id);
            }
            return redirect('productos')->with('mensaje','Registro Eliminado Exitosamente');
    }
}
