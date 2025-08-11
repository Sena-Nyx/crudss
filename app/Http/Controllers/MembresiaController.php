<?php
namespace App\Http\Controllers;

use App\Models\membresia;
use App\Models\User;
use Illuminate\Http\Request;

class MembresiaController extends Controller
{
    public function index()
    {
        $membresias = membresia::paginate(5);
        return view('membresias.index', compact('membresias'));
    }

    public function create()
    {
        $usuarios = User::all();
        return view('membresias.create', compact('usuarios'));
    }

    public function store(Request $request)
    {
        $campos = [
            'id_user' => 'required|exists:users,id',
            'fecha_inicio' => 'required|date',
            'fecha_fin' => 'required|date|after_or_equal:fecha_inicio',
            'estado' => 'required|boolean',
            'dias_restantes' => 'required|integer|min:0',
        ];
        $mensaje = [
            'required' => 'El :attribute es requerido',
            'after_or_equal' => 'La fecha de fin debe ser igual o posterior a la de inicio',
        ];

        $this->validate($request, $campos, $mensaje);

        membresia::create($request->all());
        return redirect('membresias')->with('mensaje', 'Membresía agregada correctamente');
    }

    public function edit($id)
    {
        $membresia = membresia::findOrFail($id);
        $usuarios = User::all();
        return view('membresias.update', compact('membresia', 'usuarios'));
    }

    public function update(Request $request, $id)
    {
        $campos = [
            'id_user' => 'required|exists:users,id',
            'fecha_inicio' => 'required|date',
            'fecha_fin' => 'required|date|after_or_equal:fecha_inicio',
            'estado' => 'required|boolean',
            'dias_restantes' => 'required|integer|min:0',
        ];
        $mensaje = [
            'required' => 'El :attribute es requerido',
            'after_or_equal' => 'La fecha de fin debe ser igual o posterior a la de inicio',
        ];

        $this->validate($request, $campos, $mensaje);

        $membresia = membresia::findOrFail($id);
        $membresia->update($request->all());
        return redirect('membresias')->with('mensaje', 'Membresía actualizada correctamente');
    }

    public function destroy($id)
    {
        membresia::destroy($id);
        return redirect('membresias')->with('mensaje', 'Membresía eliminada correctamente');
    }
}