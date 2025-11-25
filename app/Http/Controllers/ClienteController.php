<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Producto;
use App\Models\Categoria;
use App\Models\Pedido;
use App\Models\Personalizacion;

class ClienteController extends Controller
{

    // Catálogo
    public function catalogo(Request $request)
    {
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
        return view('cliente.catalogo.productos', compact('productos', 'productos_totales', 'categorias', 'categoria', 'orden'));
        
    }
    public function detalleProducto($id) {
        $producto = Producto::with('categoria')->findOrFail($id);
        return view('cliente.catalogo.ver-detalles', compact('producto'));
    }
    // Pedidos
    public function verPedidos()
    {
        $usuarioId = session('usuario_id');

        // Traer pedidos del usuario correcto
        $pedidos = Pedido::where('id_usuario', $usuarioId)
            ->with(['detalles.producto'])
            ->get()
            ->map(function($pedido) {

                $primerItem = $pedido->detalles->first();

                $pedido->image_url = $primerItem && $primerItem->producto->imagen
                    ? asset('storage/' . $primerItem->producto->imagen)
                    : asset('images/sin-imagen.png');  // imagen por defecto

                $pedido->producto_nombre = $primerItem ? $primerItem->producto->nombre : 'Producto';
                $pedido->cantidad = $primerItem ? $primerItem->cantidad : 1;

                // estado_class dinámico
                $pedido->estado_class = match($pedido->estado) {
                    'Pendiente'     => 'text-warning',
                    'Preparación'   => 'text-info',
                    'Enviado'       => 'text-primary',
                    'Entregado'     => 'text-success',
                    'Cancelado'     => 'text-danger',
                    default         => 'text-secondary',
                };

                // si no existe fecha de entrega
                $pedido->fecha_entrega = $pedido->fecha_pedido;

                return $pedido;
            });

        return view('cliente.pedidos.lista-pedidos', compact('pedidos'));

    }
    
    public function detallesPedidos($id){
    $pedido = Pedido::with(['detalles', 'usuario'])->findOrFail($id);

    return view('cliente.pedidos.pedidos-detalles', compact('pedido'));
    }


    // Productos personalizados
    public function personalizados()
    {
        $id_usuario = session('usuario_id');

        // Obtener los personalizados del cliente
        $personalizados = Personalizacion::where('id_usuario', $id_usuario)
            ->orderBy('fecha_solicitud', 'desc')
            ->get();

        return view('cliente.personalizados.lista-personalizado', compact('personalizados'));
    }
    public function nuevaSolicitud()
    {
        // No requiere datos dinámicos por ahora
        return view('cliente.personalizados.personalizado-crear');
    }


    // Simulación de envío del formulario
    public function guardarSolicitud(Request $request)
    {
        // Validación
        $request->validate([
            'descripcion' => 'required|string|max:500',
            'tamano' => 'required|string|max:50',
            'sabor' => 'required|string|max:50',
            'ocasion' => 'nullable|string|max:50',
            'imagen_referencia' => 'nullable|image|mimes:jpg,png,jpeg|max:4096',
            'notas_adicionales' => 'nullable|string|max:500'
        ]);

        // Subida de imagen (si el cliente envía una)
        $rutaImagen = null;
    
        if ($request->hasFile('imagen_referencia')) {
            $rutaImagen = $request->file('imagen_referencia')->store('personalizados', 'public');
        }

        // Crear registro real en la base de datos
        Personalizacion::create([
            'id_usuario' => session('usuario_id'),
            'descripcion' => $request->descripcion,
            'tamano' => $request->tamano,
            'sabor' => $request->sabor,
            'ocasion' => $request->ocasion,
            'porciones' => 0,
            'imagen_referencia' => $rutaImagen,
            'notas_adicionales' => $request->notas_adicionales,
            'costo_estimado' => null, // El admin lo define luego
            'estado' => 'Pendiente'
    ]);

        return redirect()
            ->route('cliente.personalizados')
            ->with('success', 'Pedido a espera de confirmación');
    }

    public function detallesPersonalizado($id)
    {
        $personalizado = Personalizacion::where('id_personalizacion', $id)
            ->where('id_usuario', session('usuario_id'))
            ->firstOrFail();

        return view('cliente.personalizados.personalizado-detalles', compact('personalizado'));
    }

    public function editarPersonalizado($id)
    {
        $personalizado = Personalizacion::where('id_personalizacion', $id)
            ->where('id_usuario', session('usuario_id'))
            ->firstOrFail();

        return view('cliente.personalizados.personalizado-editar', compact('personalizado'));
    }

    public function actualizarPersonalizado(Request $request, $id)
    {
        $personalizado = Personalizacion::where('id_personalizacion', $id)
            ->where('id_usuario', session('usuario_id'))
            ->firstOrFail();

        if (!in_array($personalizado->estado, ['Pendiente', 'En Diseño'])) {
            return back()->with('error', 'No puedes modificar una solicitud en este estado.');
        }

        $request->validate([
            'descripcion' => 'required|string|max:500',
            'tamano' => 'required|string|max:50',
            'sabor' => 'required|string|max:50',
            ]);

        $personalizado->update([
            'descripcion' => $request->descripcion,
            'tamano' => $request->tamano,
            'sabor' => $request->sabor,
            'ocasion' => $request->ocasion ?? $personalizado->ocasion,
            'notas_adicionales' => $request->notas_adicionales ?? $personalizado->notas_adicionales,
        ]);

        return redirect()->route('cliente.personalizados.detalles', $id)
            ->with('success', 'Solicitud actualizada correctamente.');
    }

    public function eliminarPersonalizado($id)
    {
        $personalizado = Personalizacion::where('id_personalizacion', $id)
            ->where('id_usuario', session('usuario_id'))
            ->firstOrFail();

        if (!in_array($personalizado->estado, ['Pendiente', 'Rechazado'])) {
            return back()->with('error', 'No puedes eliminar una solicitud procesada o aprobada.');
        }

        $personalizado->delete();

        return redirect()->route('cliente.personalizados')
            ->with('success', 'Solicitud eliminada correctamente.');
    }
}



