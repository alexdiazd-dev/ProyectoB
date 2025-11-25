<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Producto;

class CarritoController extends Controller
{
    /* ============================================================
       OBTENER EL CARRITO ACTUAL
    ============================================================ */
    public function obtenerCarrito()
    {
        $carrito = session()->get('carrito', []);
        return response()->json([
            'carrito' => $carrito,
            'total' => $this->calcularTotal($carrito)
        ]);
    }

    /* ============================================================
       AGREGAR PRODUCTO AL CARRITO
    ============================================================ */
    public function agregar(Request $request, $id)
    {
        if (!session()->has('usuario_id')) {
            return response()->json(['error' => 'No autenticado'], 401);
        }

        $producto = Producto::find($id);

        if (!$producto) {
            return response()->json(['error' => 'Producto no encontrado'], 404);
        }

        $carrito = session()->get('carrito', []);

        // Si ya está en el carrito → aumentar cantidad
        if (isset($carrito[$id])) {
            $carrito[$id]['cantidad'] += 1;
        } 
        else {
            // Agregar producto nuevo
            $carrito[$id] = [
                'id'       => $producto->id_producto,
                'nombre'   => $producto->nombre,
                'precio'   => $producto->precio,
                'imagen_url' => asset('storage/productos/' . $producto->imagen),
                'imagen'   => $producto->imagen,
                'cantidad' => 1
            ];
        }

        session()->put('carrito', $carrito);

        return response()->json([
            'mensaje' => 'Producto agregado',
            'carrito' => $carrito,
            'total'   => $this->calcularTotal($carrito)
        ]);
    }

    /* ============================================================
       ACTUALIZAR CANTIDAD
    ============================================================ */
    public function actualizarCantidad(Request $request, $id)
    {
        if (!session()->has('usuario_id')) {
            return response()->json(['error' => 'No autenticado'], 401);
        }

        $carrito = session()->get('carrito', []);

        if (!isset($carrito[$id])) {
            return response()->json(['error' => 'Producto no encontrado'], 404);
        }

        $cantidad = max(1, intval($request->cantidad));
        $carrito[$id]['cantidad'] = $cantidad;

        session()->put('carrito', $carrito);

        return response()->json([
            'mensaje' => 'Cantidad actualizada',
            'carrito' => $carrito,
            'total'   => $this->calcularTotal($carrito)
        ]);
    }

    /* ============================================================
       ELIMINAR UN PRODUCTO DEL CARRITO
    ============================================================ */
    public function eliminar($id)
    {
        if (!session()->has('usuario_id')) {
            return response()->json(['error' => 'No autenticado'], 401);
        }

        $carrito = session()->get('carrito', []);

        if (isset($carrito[$id])) {
            unset($carrito[$id]);
        }

        session()->put('carrito', $carrito);

        return response()->json([
            'mensaje' => 'Producto eliminado',
            'carrito' => $carrito,
            'total'   => $this->calcularTotal($carrito)
        ]);
    }

    /* ============================================================
       VACIAR TODO EL CARRITO
    ============================================================ */
    public function vaciar()
    {
        if (!session()->has('usuario_id')) {
            return response()->json(['error' => 'No autenticado'], 401);
        }

        session()->forget('carrito');

        return response()->json([
            'mensaje' => 'Carrito vaciado',
            'carrito' => [],
            'total'   => 0
        ]);
    }

    /* ============================================================
       CALCULAR TOTAL DEL CARRITO
    ============================================================ */
    private function calcularTotal($carrito)
    {
        $total = 0;

        foreach ($carrito as $item) {
            $total += $item['precio'] * $item['cantidad'];
        }

        return number_format($total, 2, '.', '');
    }
}
