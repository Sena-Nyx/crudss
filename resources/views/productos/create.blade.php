
@extends('layouts.app')
@section('content')
<div class="container"> 
    <form action="{{url('/productos')}}" method="POST" enctype="multipart/form-data">
        @csrf
        @include('productos.form',['modo'=>'Guardar'])
    </form>
</div>
@endsection
