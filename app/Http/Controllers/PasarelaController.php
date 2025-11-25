<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pedido;
use App\Models\DetallePedido;
use App\Models\Pago;

class PasarelaController extends Controller
{
    /* ============================================================
       PASO 1: FORMULARIO DE ENVÍO (GET)
    ============================================================ */
    public function envio()
    {
        return view('cliente.pasarela.envio');
    }

    /* ============================================================
       PASO 1: GUARDAR DATOS DE ENVÍO (POST)
    ============================================================ */
    public function guardarEnvio(Request $request)
    {
        $request->validate([
            'nombre'       => 'required|regex:/^[A-Za-zÁÉÍÓÚáéíóúÑñ ]+$/',
            'apellido'     => 'required|regex:/^[A-Za-zÁÉÍÓÚáéíóúÑñ ]+$/',
            'correo'       => 'required|email',
            'telefono'     => 'required|digits:9',
            'direccion'    => 'required|string',
            'ciudad'       => 'required|regex:/^[A-Za-zÁÉÍÓÚáéíóúÑñ ]+$/',
            'departamento' => 'required|regex:/^[A-Za-zÁÉÍÓÚáéíóúÑñ ]+$/',
            'notas'        => 'nullable|string',
        ]);

        session(['envio' => $request->all()]);

        return redirect()->route('cliente.pasarela.pago');
    }

    /* ============================================================
       PASO 2: MÉTODO DE PAGO (GET)
    ============================================================ */
    public function pago(){
        if (!session()->has('envio')) {
            return redirect()->route('cliente.pasarela.envio');
        }

        // Calcular total
        $carrito = session('carrito', []);
        $total = 0;
        foreach ($carrito as $item) {
            $total += $item['precio'] * $item['cantidad'];
        }
        return view('cliente.pasarela.pago', compact('total'));
    }

    /* ============================================================
       PASO 2: GUARDAR MÉTODO DE PAGO (POST)
    ============================================================ */
    public function guardarPago(Request $request){
        // 1. Validar que seleccionaron un método de pago
        $request->validate([
            'metodo' => 'required|in:Yape,Plin,Tarjeta,Contra Entrega'
        ]);

        // 2. Validaciones específicas por método seleccionado
        if ($request->metodo === 'Tarjeta') {

            $request->validate([
            'tarjeta_numero' => ['required','digits:16'],

            // Solo letras y espacios
            'tarjeta_nombre' => ['required','regex:#^[A-Za-zÁÉÍÓÚáéíóúÑñ ]+$#'],

            // Formato MM/AA usando delimitador #
            'tarjeta_fecha' => ['required','regex:#^(0[1-9]|1[0-2])/[0-9]{2}$#'],

            // 3 dígitos numéricos
            'tarjeta_cvv' => ['required','digits:3'],
            ]);

        } elseif ($request->metodo === 'Contra Entrega') {

            // Si quieres validar algo adicional en efectivo, aquí va
            // Por ahora no requiere nada obligatorio

        } elseif (in_array($request->metodo, ['Yape', 'Plin'])) {

            // Opcional: validar que suba comprobante QR, código, etc.
            // Por ahora nada obligatorio

        }

        // 3. Guardar selección del método
        session(['metodo_pago' => $request->metodo]);

        // 4. Ir al paso 3
        return redirect()->route('cliente.pasarela.confirmacion');
    }


    /* ============================================================
       PASO 3: CONFIRMACIÓN Y REGISTRO REAL DEL PEDIDO
    ============================================================ */
    public function confirmacion()
    {
        if (!session()->has('envio') || !session()->has('metodo_pago')) {
            return redirect()->route('cliente.pasarela.envio');
        }

        $carrito = session('carrito', []);

        if (empty($carrito)) {
            return redirect()->route('cliente.catalogo')
                ->with('error', 'Tu carrito está vacío.');
        }

        // TOTAL DEL PEDIDO
        $total = 0;
        foreach ($carrito as $item) {
            $total += $item['precio'] * $item['cantidad'];
        }

        // Crear pedido
        $pedido = Pedido::create([
            'id_usuario' => session('usuario_id'),
            'total'      => $total,
            'estado'     => 'Pendiente'
        ]);

        // Crear detalle por cada producto del carrito
        foreach ($carrito as $item) {
            DetallePedido::create([
                'id_pedido'  => $pedido->id_pedido,
                'id_producto'=> $item['id'],
                'cantidad'   => $item['cantidad'],
                'subtotal'   => $item['precio'] * $item['cantidad'],
            ]);
        }

        // Registrar pago
        Pago::create([
            'id_pedido'   => $pedido->id_pedido,
            'metodo_pago' => session('metodo_pago'),
            'monto'       => $total
        ]);

        // Limpiar sesión
        session()->forget(['carrito', 'envio', 'metodo_pago']);

        return view('cliente.pasarela.confirmacion', compact('pedido'));
    }
}
