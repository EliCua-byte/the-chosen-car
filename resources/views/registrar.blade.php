<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Registrar vehículo</title>
</head>
<body>

<h1>Registrar vehículo</h1>

<form method="POST" action="/registro">
    @csrf
    <!-- Aquí escribirás tus campos -->
    <label for="marca"> Marca </label>
    <input type="text" name="marca" id="marca" value="{{old("marca")}}" required>
    @error('marca')
    <p style="color: red">
        {{$message}}
    </p>
    @enderror

    <label for="modelo"> Modelo </label>
    <input type="text" name="modelo" id="modelo" value="{{old("modelo")}}" required>
    @error('modelo')
    <p style="color: red">
        {{$message}}
    </p>
    @enderror

    <label for="anio"> Año </label>
    <input type="number" name="anio" id="anio" value="{{old("anio")}}" required>
    @error('anio')
    <p style="color: red">
        {{$message}}
    </p>
    @enderror

    <label for="precio"> Precio </label>
    <input type="number" name="precio" id="precio" value="{{old("precio")}}" required>
    @error('precio')
    <p style="color: red">
        {{$message}}
    </p>
    @enderror

    <button type="submit">
        Registrar vehículo
    </button>
</form>

</body>
</html>
