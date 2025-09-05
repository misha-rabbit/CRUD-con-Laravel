<h1>{{$modo}}Empleado</h1>
@if (count($errors)>0)
    <div class="alert alert-danger" role="alert">
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{$error}}</li>
            @endforeach
        </ul>
    </div>
@endif

    <div class="form-group">
    <label for="nombre">Nombre:</label>
    <input type="text" class="form-control" id="nombre" name="nombre" value="{{isset($empleado->nombre)? $empleado->nombre : old('nombre')}}">

</div>

    <div class="form-group">
    <label for="ApellidoPaterno">Apellido Paterno:</label>
    <input type="text" class="form-control" id="ApellidoPaterno" name="ApellidoPaterno" value="{{isset($empleado->ApellidoPaterno)? $empleado->ApellidoPaterno : old('ApellidoPaterno')}}">

</div>

    <div class="form-group">
    <label for="ApellidoMaterno">Apellido Materno:</label>
    <input type="text" class="form-control" id="ApellidoMaterno" name="ApellidoMaterno" value="{{isset($empleado->ApellidoMaterno)? $empleado->ApellidoMaterno : old('ApellidoMaterno')}}">

</div>

    <div class="form-group">
    <label for="correo">correo:</label>
    <input type="text" class="form-control" id="correo" name="correo" value="{{isset($empleado->correo)? $empleado->correo : old('correo')}}">

</div>
<div class="form-group">
    <label for="foto">foto:</label>
    @if (isset($empleado->Foto))
    <img class="img-thumbnail img-fluid" src="{{ asset('storage/').'/'.$empleado->foto }}" alt="" width="100">
    @endif
    <input type="file" class="form-control" id="foto" name="foto" value="">

</div>
    <input class="btn btn-outline-success" type="submit" value="{{$modo}}datos">
    <a class="btn btn-primary" href="{{url('empleado')}}">Regresar</a>