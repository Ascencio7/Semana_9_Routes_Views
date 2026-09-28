<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Productos</title>
    <style>
        body {
            margin: 0;
            background: #f3f3f3;
            font-family: Arial, sans-serif;
            color: #111;
        }

        .contenedor {
            width: 100%;
            padding: 20px 0 0;
        }

        .panel {
            width: 100%;
            max-width: 900px;
            min-height: 330px;
            background: #f5f5f5;
            border: 1px solid #d7d7d7;
            margin: 0 auto;
            padding: 25px 30px 30px;
        }

        h1 {
            margin: 0;
            font-size: 42px;
            font-weight: 700;
            line-height: 1.1;
        }

        .subtitulo {
            margin: 10px 0 18px;
            font-size: 18px;
            font-weight: 400;
        }

        .lista {
            display: block;
        }

        .producto {
            display: grid;
            grid-template-columns: 130px 250px;
            gap: 8px 12px;
            margin-bottom: 8px;
            font-size: 18px;
        }

        .producto strong {
            font-weight: 700;
        }
    </style>
</head>
<body>
    <div class="contenedor">
        <div class="panel">
            <h1>Productos</h1>
            <p class="subtitulo">Listado de Productos</p>

            @foreach ($productos as $producto)
                <div class="producto">
                    <div><strong>Código:</strong></div>
                    <div>{{ $producto['codigo'] }}</div>

                    <div><strong>Nombre:</strong></div>
                    <div>{{ $producto['nombre'] }}</div>

                    <div><strong>Precio:</strong></div>
                    <div>{{ $producto['precio'] }}</div>
                </div>
            @endforeach
        </div>
    </div>
</body>
</html>
