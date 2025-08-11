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

    <h2 class="text-center text-primary mb-4">{{$modo}} Membresía</h2>
    <div class="mx-auto" style="width:100%;max-width:400px;">
        <label>Usuario</label>
        <select class="form-control mb-3" name="id_user" id="id_user">
            <option value="">Seleccione un usuario</option>
            @foreach($usuarios as $usuario)
                <option value="{{$usuario->id}}" {{ (isset($membresia->id_user) && $membresia->id_user == $usuario->id) ? 'selected' : '' }}>
                    {{$usuario->name}}
                </option>
            @endforeach
        </select>
        <label>Fecha Inicio</label>
        <input class="form-control mb-3" type="date" value="{{isset($membresia->fecha_inicio)?$membresia->fecha_inicio:old('fecha_inicio')}}" name="fecha_inicio" id="fecha_inicio">
        <label>Fecha Fin</label>
        <input class="form-control mb-3" type="date" value="{{isset($membresia->fecha_fin)?$membresia->fecha_fin:old('fecha_fin')}}" name="fecha_fin" id="fecha_fin">
        <label>Estado</label>
        <select class="form-control mb-3" name="estado" id="estado">
            <option value="1" {{ (isset($membresia->estado) && $membresia->estado == 1) ? 'selected' : '' }}>Activo</option>
            <option value="0" {{ (isset($membresia->estado) && $membresia->estado == 0) ? 'selected' : '' }}>Inactivo</option>
        </select>
        <label>Dias Restantes</label>
        <input class="form-control mb-3" type="number" value="30" name="dias_restantes" id="dias_restantes" min="0" readonly>
        <input type="submit" value="{{$modo}} Registro" class="btn btn-primary w-100">
    </div>
</div>