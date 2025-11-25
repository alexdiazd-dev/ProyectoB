<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pedido;
use App\Models\DetallePedido;

class AdminPedidoController extends Controller
{
    /**
     * Mostrar lista de pedidos del cliente (vista admin)
     */
    public function verPedidos()
    {
        // Traer pedidos con usuario y su primer producto
        $pedidos = Pedido::with(['usuario', 'detalles.producto'])
            ->orderBy('id_pedido', 'DESC')
            ->get();

        // Generar una imagen por cada pedido (primer producto)
        foreach ($pedidos as $pedido) {
            $primerItem = $pedido->detalles->first();

            $pedido->image_url = $primerItem && $primerItem->producto
                ? asset('storage/productos/' . $primerItem->producto->imagen)
                : asset('images/no-image.png');

            $pedido->producto_nombre = $primerItem && $primerItem->producto
                ? $primerItem->producto->nombre
                : 'Producto eliminado';
        }

        return view('admin.pedidos.gestion-pedidos', compact('pedidos'));
    }


    /**
     * Mostrar detalles de un pedido específico
     */
    public function detallesPedido($id)
    {
        // Obtener pedido + usuario + detalles + productos
        $pedido = Pedido::with(['usuario', 'detalles.producto'])
            ->findOrFail($id);

        return view('admin.pedidos.detalles-pedido', compact('pedido'));
    }


    /**
     * Actualizar estado desde el panel admin
     */
    public function actualizarEstado(Request $request, $id){
        $request->validate([
            'estado' => 'required|string'
        ]);

        $pedido = Pedido::findOrFail($id);
        $pedido->estado = $request->estado;
        $pedido->save();

        return back()->with('ok', 'Estado actualizado');
    }

}
