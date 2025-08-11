<?php

namespace App\Http\Controllers;

use App\Models\ventas;
use App\Models\empleado;
use App\Models\producto;
use Illuminate\Http\Request;

class VentaController extends Controller
{
    public function index()
    {
        $listado['ventas'] = ventas::with(['empleado', 'producto'])->paginate(10);
        return view('ventas.index', $listado);
    }

    public function create()
    {
        $empleados = empleado::all();
        $productos = producto::all();
        return view('ventas.create', compact('empleados', 'productos'));
    }

    public function store(Request $request)
    {
        $validacion = [
            'id_empleado' => 'required|exists:empleados,id',
            'id_producto' => 'required|exists:productos,id',
            'fecha'       => 'required|date',
            'cantidad'    => 'required|integer|min:1',
            'subtotal'    => 'required|numeric|min:0',
            'total'       => 'required|numeric|min:0',
        ];

        $msj = [
            'required' => 'El :attribute es requerido',
            'exists'   => 'El :attribute seleccionado no es válido',
            'min'      => 'El :attribute debe ser mayor a 0',
            'numeric'  => 'El :attribute debe ser numérico',
            'integer'  => 'El :attribute debe ser un número entero',
        ];

        $this->validate($request, $validacion, $msj);

        ventas::create($request->all());
        return redirect('ventas')->with('mensaje', 'Venta registrada con éxito');
    }

    public function edit($id)
    {
        $venta = ventas::findOrFail($id);
        $empleados = empleado::all();
        $productos = producto::all();
        return view('ventas.update', compact('venta', 'empleados', 'productos'));
    }

    public function update(Request $request, $id)
    {
        $validacion = [
            'id_empleado' => 'required|exists:empleados,id',
            'id_producto' => 'required|exists:productos,id',
            'fecha'       => 'required|date',
            'cantidad'    => 'required|integer|min:1',
            'subtotal'    => 'required|numeric|min:0',
            'total'       => 'required|numeric|min:0',
        ];

        $msj = [
            'required' => 'El :attribute es requerido',
            'exists'   => 'El :attribute seleccionado no es válido',
            'min'      => 'El :attribute debe ser mayor a 0',
            'numeric'  => 'El :attribute debe ser numérico',
            'integer'  => 'El :attribute debe ser un número entero',
        ];

        $this->validate($request, $validacion, $msj);

        ventas::where('id_venta', $id)->update($request->except(['_token', '_method']));
        return redirect('ventas')->with('mensaje', 'Venta actualizada con éxito');
    }

    public function destroy($id)
    {
        ventas::destroy($id);
        return redirect('ventas')->with('mensaje', 'Venta eliminada con éxito');
    }
}