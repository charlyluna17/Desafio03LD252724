<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestión de Pedidos</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

    <div class="container mt-5">
        <div class="row">
            <div class="col-md-12">
                
                @if(session('success'))
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif

                <div class="card shadow">
                    <div class="card-header bg-dark text-white d-flex justify-content-between align-items-center">
                        <h4 class="mb-0">📦 Órdenes y Pedidos de Pastelería</h4>
                        <div>
                            <a href="{{ route('productos.index') }}" class="btn btn-outline-light btn-sm me-2">🍰 Ver Productos</a>
                            <a href="{{ route('clientes.index') }}" class="btn btn-outline-light btn-sm me-2">👥 Ver Clientes</a>
                            <a href="{{ route('pedidos.create') }}" class="btn btn-primary btn-sm">➕ Nuevo Pedido</a>
                        </div>
                    </div>
                    <div class="card-body">
                        <table class="table table-hover table-bordered align-middle">
                            <thead class="table-dark">
                                <tr>
                                    <th>ID</th>
                                    <th>Cliente</th>
                                    <th>Postre Solicitado</th>
                                    <th>Cantidad</th>
                                    <th>Total a Pagar</th>
                                    <th class="text-center" style="width: 120px;">Acciones</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($pedidos as $pedido)
                                    <tr>
                                        <td>{{ $pedido->id }}</td>
                                        <td><strong>{{ $pedido->cliente->nombre }}</strong></td>
                                        <td>{{ $pedido->producto->nombre }}</td>
                                        <td><span class="badge bg-secondary fs-6">{{ $pedido->cantidad }}</span></td>
                                        <td><strong class="text-success">${{ number_format($pedido->total, 2) }}</strong></td>
                                        <td class="text-center">
                                            <form action="{{ route('pedidos.destroy', $pedido->id) }}" method="POST">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('¿Cancelar este pedido de la pastelería?')">🗑️ Cancelar</button>
                                            </form>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="text-center text-muted">No hay pedidos registrados todavía en el sistema.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>