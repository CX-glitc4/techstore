<?php

namespace App\Http\Controllers;

use App\Models\Producto;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ProductoController extends Controller
{
    private array $mensajes = [
        'codigo.required'    => 'El código es obligatorio.',
        'codigo.unique'      => 'Ya existe un producto con ese código.',
        'nombre.required'    => 'El nombre es obligatorio.',
        'categoria.required' => 'La categoría es obligatoria.',
        'precio.required'    => 'El precio es obligatorio.',
        'precio.numeric'     => 'El precio debe ser numérico.',
        'precio.gt'          => 'El precio debe ser mayor a 0.',
        'stock.required'     => 'El stock es obligatorio.',
        'stock.integer'      => 'El stock debe ser un número entero.',
        'stock.min'          => 'El stock no puede ser negativo.',
        'estado.required'    => 'El estado es obligatorio.',
        'estado.in'          => 'El estado no es válido.',
    ];

    private function reglas(?int $id = null): array
    {
        return [
            'codigo'    => ['required', 'string', 'max:20', Rule::unique('productos', 'codigo')->ignore($id)],
            'nombre'    => ['required', 'string', 'max:100'],
            'categoria' => ['required', 'string', 'max:50'],
            'precio'    => ['required', 'numeric', 'gt:0'],
            'stock'     => ['required', 'integer', 'min:0'],
            'estado'    => ['required', 'in:activo,inactivo'],
        ];
    }

    // READ: listar productos
    public function index(Request $request)
    {
        $buscar = $request->input('buscar');

        $productos = Producto::when($buscar, function ($q) use ($buscar) {
                $q->where('nombre', 'like', "%{$buscar}%")
                  ->orWhere('codigo', 'like', "%{$buscar}%")
                  ->orWhere('categoria', 'like', "%{$buscar}%");
            })
            ->orderBy('id', 'desc')
            ->paginate(10)
            ->withQueryString();

        return view('productos.index', compact('productos', 'buscar'));
    }

    // CREATE: formulario
    public function create()
    {
        return view('productos.create');
    }

    // CREATE: guardar
    public function store(Request $request)
    {
        $datos = $request->validate($this->reglas(), $this->mensajes);
        Producto::create($datos);

        return redirect()->route('productos.index')
            ->with('success', 'Producto registrado correctamente.');
    }

    // UPDATE: formulario precargado
    public function edit(Producto $producto)
    {
        return view('productos.edit', compact('producto'));
    }

    // UPDATE: actualizar
    public function update(Request $request, Producto $producto)
    {
        $datos = $request->validate($this->reglas($producto->id), $this->mensajes);
        $producto->update($datos);

        return redirect()->route('productos.index')
            ->with('success', 'Producto actualizado correctamente.');
    }

    // DELETE: eliminar
    public function destroy(Producto $producto)
    {
        $producto->delete();

        return redirect()->route('productos.index')
            ->with('success', 'Producto eliminado correctamente.');
    }
}
