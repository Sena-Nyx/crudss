@extends('layouts.app')
@section('content')
<div class="container">
    <form action="{{url('/ventas')}}" method="POST">
        @csrf
        @include('ventas.form', ['modo'=>'Guardar'])
    </form>
</div>
@endsection