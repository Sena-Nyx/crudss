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

    <h2 class="text-center text-primary mb-4">{{$modo}} Producto</h2>
    <div class="mx-auto" style="width:100%;max-width:400px;">
        <input type="text" value="{{isset($producto->Nombres)?$producto->Nombres:''}}"  name="Nombres" id="Nombres" placeholder="Nombre"><br><br>
        <textarea value="{{isset($producto->Descripcion)?$producto->Descripcion:''}}"  name="Descripcion" id="Descripcion" placeholder=" Descripcion"></textarea><br><br>
        <input type="number" value="{{isset($producto->Precio_de_compra)?$producto->Precio_de_compra:''}}" name="Precio_de_compra" id="Precio_de_compra" placeholder=" precio de la compra"><br><br>
        <input type="number" value="{{isset($producto->Precio_de_venta)?$producto->Precio_de_venta:''}}" name="Precio_de_venta" id="Precio_de_venta" placeholder=" precio de venta "><br><br>
        <select  value="{{isset($producto->Precio_de_venta)?$producto->Precio_de_venta:''}}" name="Estado" id="Estado" required>
            <option value="">-- Estado --</option>
            <option value="activo">Activo</option>
            <option value="inactivo">Inactivo</option>
            <option value="pendiente">Pendiente</option>
        </select><br><br>
        <input type="file" name="Foto" id="Foto"><br>
        @if(isset($producto->Foto))
            <img src="{{asset('storage').'/'.$producto->Foto}}" alt="feee" width="100" > 
        @endif
        <br>
        <input type="submit" value="{{$modo}} Registro">
    </div>
</div>