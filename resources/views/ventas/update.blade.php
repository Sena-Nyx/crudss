@extends('layouts.app')
@section('content')
<div class="container">
    <form action="{{url('/ventas/'.$venta->id_venta)}}" method="POST">
        @csrf
        {{method_field('PATCH')}}
        @include('ventas.form', ['modo'=>'Actualizar'])
    </form>
</div>
@endsection