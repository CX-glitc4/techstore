@extends('layouts.app')

@section('title', 'Nuevo producto | TechStore')

@section('content')
<div class="card p-4">
    <h3 class="mb-4"><i class="bi bi-plus-circle"></i> Registrar producto</h3>

    <form action="{{ route('productos.store') }}" method="POST" novalidate>
        @csrf
        @include('productos._form')

        <div class="mt-4">
            <button type="submit" class="btn btn-primary"><i class="bi bi-save"></i> Guardar</button>
            <a href="{{ route('productos.index') }}" class="btn btn-secondary">Cancelar</a>
        </div>
    </form>
</div>
@endsection
