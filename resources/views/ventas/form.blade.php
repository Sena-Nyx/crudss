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

    <h2 class="text-center text-primary mb-4">{{$modo}} Venta</h2>
    <div class="mx-auto" style="width:100%;max-width:400px;">
        <label>Empleado</label>
        <select class="form-control mb-3" name="id_empleado" id="id_empleado" required>
            <option value="">Seleccione un empleado</option>
            @foreach($empleados as $empleado)
                <option value="{{$empleado->id}}" {{ (isset($venta->id_empleado) && $venta->id_empleado == $empleado->id) ? 'selected' : '' }}>
                    {{$empleado->Nombres}} {{$empleado->PrimerApel}}
                </option>
            @endforeach
        </select>
        <label>Producto</label>
        <select class="form-control mb-3" name="id_producto" id="id_producto" required>
            <option value="">Seleccione un producto</option>
            @foreach($productos as $producto)
                <option value="{{$producto->id}}" {{ (isset($venta->id_producto) && $venta->id_producto == $producto->id) ? 'selected' : '' }}>
                    {{$producto->Nombres}}
                </option>
            @endforeach
        </select>
        <label>Fecha</label>
        <input class="form-control mb-3" type="datetime-local" value="{{isset($venta->fecha)?date('Y-m-d\TH:i', strtotime($venta->fecha)):old('fecha')}}" name="fecha" id="fecha" required>
        <label>Cantidad</label>
        <input class="form-control mb-3" type="number" value="{{isset($venta->cantidad)?$venta->cantidad:old('cantidad')}}" name="cantidad" id="cantidad" min="1" required>
        <label>Subtotal</label>
        <input class="form-control mb-3" type="number" step="0.01" value="{{isset($venta->subtotal)?$venta->subtotal:old('subtotal')}}" name="subtotal" id="subtotal" min="0" required>
        <label>Total</label>
        <input class="form-control mb-3" type="number" step="0.01" value="{{isset($venta->total)?$venta->total:old('total')}}" name="total" id="total" min="0" required>
        <input type="submit" value="{{$modo}} Registro" class="btn btn-primary w-100">
    </div>
</div>