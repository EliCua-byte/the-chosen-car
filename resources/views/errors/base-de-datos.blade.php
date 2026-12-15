<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Catálogo · El carro elegido</title>
    <style>
        body {
            display: grid;
            place-items: center;
            min-height: 100dvh;
            margin: 0;
            padding: 1rem;
            box-sizing: border-box;
            background: #faf5ee;
            color: #2b130d;
            font: 1rem/1.5 system-ui, sans-serif;
        }

        main {
            max-width: 28rem;
            padding: 1.5rem;
            border: 1px solid #ead1ae;
            border-radius: 1rem;
            background: #fffdf9;
        }

        h1 {
            margin: 0;
            font-size: 1.5rem;
        }

        a {
            color: #79431f;
            font-weight: 600;
        }
    </style>
</head>
<body>
    <main>
        <h1>No pudimos cargar la página</h1>
        <p>{{ $mensaje }}</p>
        <a href="{{ route('catalogo.index') }}">Volver al catálogo</a>
    </main>
</body>
</html>
