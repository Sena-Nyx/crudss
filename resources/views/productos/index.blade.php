<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    @extends('layouts.app')
    @section('content')
    <div class="container">
        <h2>Productos</h2>

        @if(Session::has('mensaje'))
            <div class="alert alert-success alert-dismissible" role="alert">
                {{Session::get('mensaje')}}
            </div>
        @endif

        <br> <a href="{{url('/productos/create')}}" class="btn btn-danger">Nuevo Producto</a>
        <table class="table table-light">
            <thead class="thed-light">
            <tr>
                <th>ID</th>
                <th>Foto</th>
                <th>Nombre</th>
                <th>Descripcion</th>
                <th>Precio de venta </th>
                <th>Precio de Compra </th>
                <th>Estado</th>
                <th>Accion</th>
            </tr>
            </thead>
            <tbody>
                @foreach ($productos as $datos)
                <tr>
                    <td>{{$datos->id}}</td>
                    <td><img src="{{asset('storage').'/'.$datos->Foto}}" alt="" width="100" height="100"></td>
                    <td>{{$datos->Nombres}}</td>
                    <td>{{$datos->Descripcion}}</td>
                    <td>{{ number_format($datos->Precio_de_compra, 0, ',', '.') }}</td>
                    <td>{{ number_format($datos->Precio_de_venta, 0, ',', '.') }}</td>
                    <td>{{$datos->Estado}}</td>
                    <td>
                        <a href="{{url('/productos/'.$datos->id.'/edit')}}" class="btn btn-warning">Editar</a> |
                        <form action="{{url('/productos/'.$datos->id)}}" method="POST" class="d-inline">
                            @csrf
                            {{method_field('DELETE')}}
                            <input type="submit" onclick="return confirm('Desea Eliminar?')" class="btn btn-danger" value="Eliminar">
                        </form> 
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
        {!! $productos->Links() !!}
    </div>
    @endsection
</body>
</html>