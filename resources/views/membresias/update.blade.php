@extends('layouts.app')
@section('content')
<div class="container">
    <form action="{{url('/membresias/'.$membresia->id_membresia)}}" method="POST">
        @csrf
        {{method_field('PATCH')}}
        @include('membresias.form',['modo'=>'Actualizar'])
    </form>
</div>
@endsection