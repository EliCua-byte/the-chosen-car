<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>The Chosen Car</title>
</head>
<body>
<h1> VEHICULOS VERIFICADOS </h1>
<p> VEHICULOS YA VERIFICADOS </p>
@foreach($vehiculos as $vehiculo)
    @if($vehiculo["precio"] <= 300000)
    <p>
        NOMBRE DE LOS VEHICULOS: {{ $vehiculo['nombre'] }}
    </p>
    <p>
        PRECIO DEL VEHICULO: {{ number_format($vehiculo['precio'], 2)  }}
    </p>
    <p>
        AÑO DEL VEHICULO: {{ $vehiculo['anio']  }}
    </p>
    @endif
@endforeach

</body>
</html>

<?php
