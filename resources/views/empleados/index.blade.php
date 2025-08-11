<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Index</title>
</head>
<body>
    
    @extends('layouts.app')
    @section('content')
    <div class="container">
        <h2>Empleados</h2>

        @if(Session::has('mensaje'))
            <div class="alert alert-success alert-dismissible" role="alert">
                {{Session::get('mensaje')}}
            </div>
        @endif

        <br> <a href="{{url('/empleados/create')}}" class="btn btn-danger">Nuevo Empleado</a>
        <table class="table table-light">
            <thead class="thead-light">
                <tr>
                    <th>ID</th>
                    <th>Foto</th>
                    <th>Nombre</th>
                    <th>P. Apellido</th>
                    <th>S. Apellido</th>
                    <th>Correo</th>
                    <th>Accion</th>
                </tr>
            </thead>

            <tbody>
                @foreach ($empleados as $datos)
                <tr>
                    <td>{{$datos->id}}</td>
                    <td> <img src="{{asset('storage').'/'.$datos->Foto}}" alt="" width="100" height="100"> </td>
                    <td>{{$datos->Nombres}}</td>
                    <td>{{$datos->PrimerApel}}</td>
                    <td>{{$datos->SegundoApel}}</td>
                    <td>{{$datos->Correo}}</td>
                    <td> <a href="{{url('/empleados/'.$datos->id.'/edit')}}" class="btn btn-warning">Editar</a> | 
                        <form action="{{url('/empleados/'.$datos->id)}}" method="POST" class="d-inline">
                            @csrf
                            {{method_field('DELETE')}}
                            <input type="submit" onclick="return confirm('Desea Eliminar?')" class="btn btn-danger" value="Eliminar">
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
        {!! $empleados->Links() !!}
    </div>
    @endsection
</body>
</html>