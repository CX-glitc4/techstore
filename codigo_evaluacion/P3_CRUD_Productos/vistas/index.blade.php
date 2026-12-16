@extends('layouts.app')

@section('title', 'Productos | TechStore')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <h2 class="mb-0"><i class="bi bi-box-seam"></i> Inventario de productos</h2>
    <a href="{{ route('productos.create') }}" class="btn btn-primary">
        <i class="bi bi-plus-circle"></i> Nuevo producto
    </a>
</div>

<form action="{{ route('productos.index') }}" method="GET" class="mb-3">
    <div class="input-group">
        <input type="text" name="buscar" value="{{ $buscar }}" class="form-control"
               placeholder="Buscar por código, nombre o categoría">
        <button class="btn btn-outline-secondary"><i class="bi bi-search"></i> Buscar</button>
    </div>
</form>

<div class="card">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-dark">
                <tr>
                    <th>#</th>
                    <th>Código</th>
                    <th>Nombre</th>
                    <th>Categoría</th>
                    <th class="text-end">Precio (S/)</th>
                    <th class="text-center">Stock</th>
                    <th class="text-center">Estado</th>
                    <th class="text-center">Acciones</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($productos as $producto)
                    <tr>
                        <td>{{ $producto->id }}</td>
                        <td>{{ $producto->codigo }}</td>
                        <td>{{ $producto->nombre }}</td>
                        <td>{{ $producto->categoria }}</td>
                        <td class="text-end">{{ number_format($producto->precio, 2) }}</td>
                        <td class="text-center">{{ $producto->stock }}</td>
                        <td class="text-center">
                            <span class="badge {{ $producto->estado === 'activo' ? 'bg-success' : 'bg-secondary' }}">
                                {{ ucfirst($producto->estado) }}
                            </span>
                        </td>
                        <td class="text-center text-nowrap">
                            <a href="{{ route('productos.edit', $producto) }}" class="btn btn-warning btn-sm">
                                <i class="bi bi-pencil"></i> Editar
                            </a>
                            <form action="{{ route('productos.destroy', $producto) }}" method="POST" class="d-inline"
                                  onsubmit="return confirm('¿Seguro que deseas eliminar el producto {{ $producto->codigo }}?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm">
                                    <i class="bi bi-trash"></i> Eliminar
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="text-center text-muted py-4">No hay productos registrados.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="mt-3">
    {{ $productos->links('pagination::bootstrap-5') }}
</div>
@endsection
