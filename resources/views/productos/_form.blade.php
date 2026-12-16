@if ($errors->any())
    <div class="alert alert-danger">
        <strong>Corrige los siguientes errores:</strong>
        <ul class="mb-0">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div class="row g-3">
    <div class="col-md-4">
        <label class="form-label">Código</label>
        <input type="text" name="codigo" value="{{ old('codigo', $producto->codigo ?? '') }}"
               class="form-control @error('codigo') is-invalid @enderror">
        @error('codigo') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <div class="col-md-8">
        <label class="form-label">Nombre</label>
        <input type="text" name="nombre" value="{{ old('nombre', $producto->nombre ?? '') }}"
               class="form-control @error('nombre') is-invalid @enderror">
        @error('nombre') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <div class="col-md-6">
        <label class="form-label">Categoría</label>
        <input type="text" name="categoria" value="{{ old('categoria', $producto->categoria ?? '') }}"
               class="form-control @error('categoria') is-invalid @enderror">
        @error('categoria') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <div class="col-md-6">
        <label class="form-label">Estado</label>
        @php $estado = old('estado', $producto->estado ?? 'activo'); @endphp
        <select name="estado" class="form-select @error('estado') is-invalid @enderror">
            <option value="activo" {{ $estado === 'activo' ? 'selected' : '' }}>Activo</option>
            <option value="inactivo" {{ $estado === 'inactivo' ? 'selected' : '' }}>Inactivo</option>
        </select>
        @error('estado') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <div class="col-md-6">
        <label class="form-label">Precio (S/)</label>
        <input type="number" step="0.01" name="precio" value="{{ old('precio', $producto->precio ?? '') }}"
               class="form-control @error('precio') is-invalid @enderror">
        @error('precio') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <div class="col-md-6">
        <label class="form-label">Stock</label>
        <input type="number" step="1" name="stock" value="{{ old('stock', $producto->stock ?? '') }}"
               class="form-control @error('stock') is-invalid @enderror">
        @error('stock') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
</div>
