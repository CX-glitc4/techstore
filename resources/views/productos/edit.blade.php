@extends('layouts.app')

@section('title', 'Editar producto | TechStore')

@section('content')
<div class="card p-4">
    <h3 class="mb-4"><i class="bi bi-pencil-square"></i> Editar producto: {{ $producto->codigo }}</h3>

    <form action="{{ route('productos.update', $producto) }}" method="POST" novalidate>
        @csrf
        @method('PUT')
        @include('productos._form')

        <div class="mt-4">
            <button type="submit" class="btn btn-warning"><i class="bi bi-arrow-repeat"></i> Actualizar</button>
            <a href="{{ route('productos.index') }}" class="btn btn-secondary">Cancelar</a>
        </div>
    </form>
</div>
@endsection
