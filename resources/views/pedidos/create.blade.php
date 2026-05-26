<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tomar Pedido</title>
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
                        <h5 class="mb-0">📝 Registrar Nueva Orden</h5>
                    </div>
                    <div class="card-body">
                        <form action="{{ route('pedidos.store') }}" method="POST">
                            @csrf 

                            <div class="mb-3">
                                <label for="cliente_id" class="form-label">Seleccione el Cliente:</label>
                                <select name="cliente_id" id="cliente_id" class="form-select" required>
                                    <option value="">-- Seleccione un cliente --</option>
                                    @foreach($clientes as $cliente)
                                        <option value="{{ $cliente->id }}">{{ $cliente->nombre }} ({{ $cliente->telefono }})</option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="mb-3">
                                <label for="producto_id" class="form-label">Seleccione el Postre:</label>
                                <select name="producto_id" id="producto_id" class="form-select" required>
                                    <option value="">-- Seleccione un producto --</option>
                                    @foreach($productos as $producto)
                                        <option value="{{ $producto->id }}">{{ $producto->nombre }} - ${{ number_format($producto->precio, 2) }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="mb-3">
                                <label for="cantidad" class="form-label">Cantidad:</label>
                                <input type="number" name="cantidad" id="cantidad" class="form-control" value="1" min="1" required>
                            </div>

                            <div class="mb-3">
                                <label for="total" class="form-label">Total de la Orden ($):</label>
                                <input type="number" name="total" id="total" class="form-control" step="0.01" placeholder="Ej: 15.00" required>
                            </div>

                            <div class="d-flex justify-content-between">
                                <a href="{{ route('pedidos.index') }}" class="btn btn-secondary">Regresar</a>
                                <button type="submit" class="btn btn-primary">Confirmar Pedido</button>
                            </div>
                        </form>
                    </div>
                </div>

            </div>
        </div>
    </div>

</body>
</html>