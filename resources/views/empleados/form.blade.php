<div class="form-box">
    @if(count($errors)>0)
        <div class="alert alert-danger" role="alert">
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                    <li>{{$error}}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <h2 class="text-center text-primary mb-4">{{$modo}} Empleado</h2>
    <div class="mx-auto" style="width:100%;max-width:400px;">
        <input class="form-control mb-3" type="text" value="{{isset($empleado->Nombres)?$empleado->Nombres:old('Nombres')}}" name="Nombres" id="Nombres" placeholder="Nombre">
        <input class="form-control mb-3" type="text" value="{{isset($empleado->PrimerApel)?$empleado->PrimerApel:old('PrimerApel')}}" name="PrimerApel" id="PrimerApel" placeholder="Primer Apellido">
        <input class="form-control mb-3" type="text" value="{{isset($empleado->SegundoApel)?$empleado->SegundoApel:old('SegundoApel')}}" name="SegundoApel" id="SegundoApel" placeholder="Segundo Apellido">
        <input class="form-control mb-3" type="email" value="{{isset($empleado->Correo)?$empleado->Correo:old('Correo')}}" name="Correo" id="Correo" placeholder="Correo">
        <input class="form-control mb-3" type="file" name="Foto" id="Foto">
        @if(isset($empleado->Foto))
            <div class="text-center mb-3">
                <img src="{{asset('storage').'/'.$empleado->Foto}}" alt="" width="150" height="150" class="rounded">
            </div>
        @endif
        <input type="submit" value="{{$modo}} Registro" class="btn btn-primary w-100">
    </div>
</div>