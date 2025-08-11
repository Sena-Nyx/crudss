@extends('layouts.app')
@section('content')
<div class="container">
    <h2>Ventas</h2>
    @if(Session::has('mensaje'))
        <div class="alert alert-success alert-dismissible" role="alert">
            {{Session::get('mensaje')}}
        </div>
    @endif
    <br> <a href="{{url('/ventas/create')}}" class="btn btn-danger">Nueva Venta</a>
    <table class="table table-light">
        <thead class="thead-light">
            <tr>
                <th>ID</th>
                <th>Empleado</th>
                <th>Producto</th>
                <th>Fecha</th>
                <th>Cantidad</th>
                <th>Subtotal</th>
                <th>Total</th>
                <th>Acción</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($ventas as $venta)
            <tr>
                <td>{{ $venta->id_venta }}</td>
                <td>{{ $venta->id_empleado }}</td>
                <td>{{ $venta->id_producto }}</td>
                <td>{{ $venta->fecha }}</td>
                <td>{{ $venta->cantidad }}</td>
                <td>{{ number_format($venta->subtotal, 0, ',', '.') }}</td>
                <td>{{ number_format($venta->total, 0, ',', '.') }}</td>
                <td>
                    <a href="{{url('/ventas/'.$venta->id_venta.'/edit')}}" class="btn btn-warning">Editar</a> 
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
    {!! $ventas->links() !!}
</div>
@endsection