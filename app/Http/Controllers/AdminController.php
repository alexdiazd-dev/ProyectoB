<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use App\Models\Producto;
use App\Models\Categoria;
use App\Models\Pedido;
use App\Models\Personalizacion;
use App\Models\Usuario;
use App\Models\Proveedor;

class AdminController extends Controller
{
    public function productos(Request $request) {
        $categoria = $request->input('categoria', 'todas');
        $orden = $request->input('orden', 'nombre_asc');


        $query = Producto::with('categoria');

        if ($categoria !== 'todas') {
            $query->where('id_categoria', $categoria);
        }

        switch ($orden) {
            case 'precio_asc':
                $query->orderBy('precio', 'asc');
                break;

            case 'precio_desc':
                $query->orderBy('precio', 'desc');
                break;

            case 'nombre_asc':
            default:
                $query->orderBy('nombre', 'asc');
                break;
        }
        $productos = $query->get();
        $productos_totales = $query->count();
        $categorias = Categoria::all();
        return view('admin.productos.producto', compact('productos', 'productos_totales', 'categorias', 'categoria', 'orden'));
    }
    public function formAgregarProducto() {
        $categorias = Categoria::all();
        return view('admin.productos.agregarProducto', compact('categorias'));
    }
    public function storeProducto(Request $request){
        $validatedData = $request->validate([
            'id_categoria' => 'required|exists:categorias,id_categoria',
            'nombre' => 'required|string|max:120',
            'descripcion' => 'nullable|string|min:0|max:500',
            'precio' => 'required|numeric|min:0.1',
            'imagen' => 'required|image|mimes:jpeg,png,jpg,webp|max:2048',
            'stock' => 'required|integer|min:0',
            'estado' => 'required|in:Disponible,Agotado'
    ]);

        $producto = new Producto();
        $producto->id_categoria = $validatedData['id_categoria'];
        $producto->nombre = $validatedData['nombre'];
        $producto->descripcion = $validatedData['descripcion'] ?? null;
        $producto->precio = $validatedData['precio'];
        $producto->stock = $validatedData['stock'];
        $producto->estado = $validatedData['estado'];

        if ($request->hasFile('imagen')) {
            $imagenPath = $request->file('imagen')->store('productos', 'public');
            $producto->imagen = $imagenPath;
        }

        $producto->save();

        return redirect()
            ->route('admin.productos')
            ->with('success', '✅ Producto agregado correctamente.');
    }

    public function detalleProducto($id) {
        $producto = Producto::with('categoria')->findOrFail($id);
        return view('admin.productos.detalleProducto', compact('producto'));
    }

    public function formEditarProducto($id) {
        $producto = Producto::findOrFail($id);
        $categorias = Categoria::all();
        return view('admin.productos.editarProducto', compact('producto', 'categorias'));
    }

    public function updateProducto(Request $request, $id) {
        $producto = Producto::findOrFail($id);

        $validatedData = $request->validate([
            'id_categoria' => 'required|exists:categorias,id_categoria',
            'nombre' => 'required|string|max:120',
            'descripcion' => 'nullable|string|min:0|max:500',
            'precio' => 'required|numeric|min:0.1',
            'imagen' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
            'stock' => 'required|integer|min:0',
            'estado' => 'required|in:Disponible,Agotado'
        ]);

        $producto->id_categoria = $validatedData['id_categoria'];
        $producto->nombre = $validatedData['nombre'];
        $producto->descripcion = $validatedData['descripcion'] ?? null;
        $producto->precio = $validatedData['precio'];
        $producto->stock = $validatedData['stock'];
        $producto->estado = $validatedData['estado'];

        if ($request->hasFile('imagen')) {
            // Eliminar imagen anterior si existe
            if ($producto->imagen) {
                Storage::disk('public')->delete($producto->imagen);
            }
            $imagenPath = $request->file('imagen')->store('productos', 'public');
            $producto->imagen = $imagenPath;
        }

        $producto->save();

        return redirect()
            ->route('admin.productos')
            ->with('success', '✅ Producto actualizado correctamente.');
    }

        /**
     * Elimina un producto y su imagen (si existe).
     *
     * @param  int  $id
     * @return \Illuminate\Http\RedirectResponse
     */


    public function eliminarProducto($id) {
        $producto = Producto::findOrFail($id);

        // Eliminar imagen si existe
        if ($producto->imagen) {
            Storage::disk('public')->delete($producto->imagen);
        }

        $producto->delete();

        return redirect()
            ->route('admin.productos')
            ->with('success', '✅ Producto eliminado correctamente.');
    }

    public function personalizados() {
        $personalizados = Personalizacion::with('usuario')
            ->orderBy('fecha_solicitud', 'desc')
            ->get();

        return view('admin.personalizados.lista-personalizados', compact('personalizados'));
    }

    public function detallesPersonalizado($id)
    {
        $personalizado = Personalizacion::with('usuario')
            ->findOrFail($id);

        return view('admin.personalizados.detalles-personalizado', compact('personalizado'));
    
    
    }

    public function actualizarEstadoPersonalizado(Request $request, $id)
    {
        $request->validate([
            'estado' => 'required|in:Pendiente,En Diseño,Aprobado,Rechazado,Entregado'
        ]);

        $personalizado = Personalizacion::findOrFail($id);
        $personalizado->estado = $request->estado;
        $personalizado->save();

        return redirect()
            ->back()
            ->with('success', 'Estado actualizado correctamente.');
    }

    public function actualizarCostoPersonalizado(Request $request, $id)
    {
        $request->validate([
            'costo_estimado' => 'required|numeric|min:1'
        ]);

        $personalizado = Personalizacion::findOrFail($id);
        $personalizado->costo_estimado = $request->costo_estimado;
        $personalizado->save();

        return redirect()
            ->back()
            ->with('success', 'Costo estimado actualizado correctamente.');
    }


    
    public function verPedidos(Request $request)
    {
        $estado = $request->get('estado');
        $pago   = $request->get('pago');

        $query = Pedido::with('usuario');

        // FILTRO DE ESTADO
        if ($estado && $estado !== 'Todos') {
            $query->where('estado', $estado);
        }

        // FILTRO DE PAGO (si más adelante agregas el campo pago)
        if ($pago && $pago !== 'Todos') {
            $query->where('pago', $pago);
        }

        $pedidos = $query->orderBy('id_pedido', 'DESC')->get();

        return view('admin.pedidos.gestion-pedidos', compact('pedidos', 'estado', 'pago'));

    }

    public function detallesPedido($id)
    {
        $pedido = Pedido::with(['usuario', 'items'])->findOrFail($id);
        return view('admin.pedidos.detalles-pedido', compact('pedido'));
    }

    public function actualizarEstado(Request $request, $id)
    {
        $request->validate([
            'estado' => 'required|in:Pendiente,Preparación,Enviado,Entregado,Cancelado'
        ]);

        $pedido = Pedido::findOrFail($id);
        $pedido->estado = $request->estado;
        $pedido->save();

        return redirect()->back()->with('success', 'Estado actualizado correctamente.');
    }


    public function categorias() {
        $categorias = Categoria::with([
                'productos:id_producto,id_categoria,nombre'
            ])
            ->withCount('productos')
            ->orderBy('nombre')
            ->get();

        $totales = [
            'total' => $categorias->count(),
            'con_productos' => $categorias->where('productos_count', '>', 0)->count(),
            'productos_asociados' => $categorias->sum('productos_count'),
        ];

        return view('admin.categorias.categorias', compact('categorias', 'totales'));
    }

    public function crearCategoria()
    {
        return view('admin.categorias.crear');
    }

    public function storeCategoria(Request $request)
    {
        $validated = $request->validate($this->categoriaRules());

        Categoria::create($validated);

        return redirect()
            ->route('admin.categorias')
            ->with('success', 'Categoria creada correctamente.');
    }

    public function editarCategoria($id)
    {
        $categoria = Categoria::findOrFail($id);

        return view('admin.categorias.editar', compact('categoria'));
    }

    public function updateCategoria(Request $request, $id)
    {
        $categoria = Categoria::findOrFail($id);

        $validated = $request->validate($this->categoriaRules($categoria));

        $categoria->update($validated);

        return redirect()
            ->route('admin.categorias')
            ->with('success', 'Categoria actualizada correctamente.');
    }

    public function eliminarCategoria($id)
    {
        $categoria = Categoria::withCount('productos')->findOrFail($id);

        if ($categoria->productos_count > 0) {
            return redirect()
                ->route('admin.categorias')
                ->with('error', 'No puedes eliminar una categoria con productos asociados.');
        }

        $categoria->delete();

        return redirect()
            ->route('admin.categorias')
            ->with('success', 'Categoria eliminada correctamente.');
    }

    public function proveedores()
    {
        $proveedores = Proveedor::orderBy('nombre')->get();

        $totales = [
            'total' => $proveedores->count(),
            'activos' => $proveedores->where('estado', 'Activo')->count(),
        ];

        return view('admin.proveedores.proveedor', compact('proveedores', 'totales'));
    }

    public function crearProveedor()
    {
        return view('admin.proveedores.crear');
    }

    public function storeProveedor(Request $request)
    {
        $validated = $request->validate($this->proveedorRules());

        Proveedor::create($validated);

        return redirect()
            ->route('admin.proveedores')
            ->with('success', 'Proveedor registrado correctamente.');
    }

    public function editarProveedor($id)
    {
        $proveedor = Proveedor::findOrFail($id);

        return view('admin.proveedores.editar', compact('proveedor'));
    }

    public function updateProveedor(Request $request, $id)
    {
        $proveedor = Proveedor::findOrFail($id);

        $validated = $request->validate($this->proveedorRules($proveedor));

        $proveedor->update($validated);

        return redirect()
            ->route('admin.proveedores')
            ->with('success', 'Proveedor actualizado correctamente.');
    }

    public function eliminarProveedor($id)
    {
        $proveedor = Proveedor::findOrFail($id);
        $proveedor->delete();

        return redirect()
            ->route('admin.proveedores')
            ->with('success', 'Proveedor eliminado correctamente.');
    }

    private function categoriaRules(?Categoria $categoria = null): array
    {
        return [
            'nombre' => [
                'required',
                'string',
                'max:120',
                Rule::unique('categorias', 'nombre')->ignore(
                    $categoria?->id_categoria,
                    'id_categoria'
                ),
            ],
        ];
    }

    private function proveedorRules(?Proveedor $proveedor = null): array
    {   
        return [
            'nombre' => ['required', 'string', 'max:120'],
            'ruc' => [
                'required',
                'digits:11',
                'regex:/^[0-9]+$/',
                Rule::unique('proveedores', 'ruc')->ignore(
                    $proveedor?->id_proveedor,
                    'id_proveedor'
                    ),
                ],

            'correo' => ['required', 'email', 'max:120'],

            'telefono' => [
            'required',
            'digits:9',
            'regex:/^[0-9]+$/',
            ],

            'direccion' => ['required', 'string', 'max:255'],
            'estado' => ['required', 'in:Activo,Inactivo'],
        ];
    }

}
