<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Agregar Nuevo Postre</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-6">

                @if ($errors->any())
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <div class="card shadow">
                    <div class="card-header bg-primary text-white">
                        <h5 class="mb-0">🍰 Registrar Nuevo Producto</h5>
                    </div>
                    <div class="card-body">
                        <form action="{{ route('productos.store') }}" method="POST">
                            @csrf <div class="mb-3">
                                <label for="nombre" class="form-label">Nombre del Postre:</label>
                                <input type="text" name="nombre" id="nombre" class="form-control" value="{{ old('nombre') }}" placeholder="Ej: Tres Leches de Chocolate" required>
                            </div>

                            <div class="mb-3">
                                <label for="descripcion" class="form-label">Descripción (Opcional):</label>
                                <textarea name="descripcion" id="descripcion" class="form-control" rows="3" placeholder="Ej: Relleno de dulce de leche y cobertura de merengue...">{{ old('descripcion') }}</textarea>
                            </div>

                            <div class="mb-3">
                                <label for="precio" class="form-label">Precio ($):</label>
                                <input type="number" name="precio" id="precio" class="form-control" step="0.01" min="0" value="{{ old('precio') }}" placeholder="0.00" required>
                            </div>

                            <div class="d-flex justify-content-between">
                                <a href="{{ route('productos.index') }}" class="btn btn-secondary">Regresar</a>
                                <button type="submit" class="btn btn-success">Guardar Producto</button>
                            </div>
                        </form>
                    </div>
                </div>

            </div>
        </div>
    </div>

</body>
</html>