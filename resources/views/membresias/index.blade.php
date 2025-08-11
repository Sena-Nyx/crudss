@extends('layouts.app')
@section('content')
<div class="container">
    <h2>Membresias</h2>
    @if(Session::has('mensaje'))
        <div class="alert alert-success alert-dismissible" role="alert">
            {{Session::get('mensaje')}}
        </div>
    @endif

    <br> <a href="{{url('/membresias/create')}}" class="btn btn-danger">Nueva Membresia</a>
    <table class="table table-light">
        <thead class="thead-light">
            <tr>
                <th>ID</th>
                <th>Usuario</th>
                <th>Fecha Inicio</th>
                <th>Fecha Fin</th>
                <th>Estado</th>
                <th>Días Restantes</th>
                <th>Acción</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($membresias as $datos)
            <tr>
                <td>{{$datos->id_membresia}}</td>
                <td>{{$datos->id_user}}</td>
                <td>{{$datos->fecha_inicio}}</td>
                <td>{{$datos->fecha_fin}}</td>
                <td>{{$datos->estado ? 'Activo' : 'Inactivo'}}</td>
                <td>{{$datos->dias_restantes}}</td>
                <td>
                    <a href="{{url('/membresias/'.$datos->id_membresia.'/edit')}}" class="btn btn-warning">Editar</a> | 
                    <form action="{{url('/membresias/'.$datos->id_membresia)}}" method="POST" class="d-inline">
                        @csrf
                        {{method_field('DELETE')}}
                        <input type="submit" onclick="return confirm('Desea Eliminar?')" class="btn btn-danger" value="Eliminar">
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
    {!! $membresias->links() !!}
</div>
@endsection