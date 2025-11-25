<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use App\Models\Usuario;

class AuthController extends Controller
{
    public function showRegister()
    {
        return view('registro');
    }

    public function register(Request $request)
    {
        $validated = $request->validate([
            'nombre' => 'required|string|max:80',
            'apellido' => 'required|string|max:80',
            'correo' => 'required|email|unique:usuarios,correo',
            'telefono' => 'required|string|min:9|max:9',
            'contraseña' => 'required|string|min:6|confirmed',
        ]);

        $usuario = new Usuario();
        $usuario->id_rol = 2; 
        $usuario->nombre = $validated['nombre'];
        $usuario->apellido = $validated['apellido'];
        $usuario->correo = $validated['correo'];
        $usuario->telefono = $validated['telefono'];
        $usuario->contraseña = Hash::make($validated['contraseña']);
        $usuario->save();

        return redirect()->route('login')->with('success', 'Cuenta creada correctamente. Ahora puedes iniciar sesión.');
    }

    public function showLogin()
    {
        return view('login');
    }

    public function login(Request $request)
    {
        $validated = $request->validate([
            'correo' => 'required|email',
            'contraseña' => 'required|string'
        ]);

        $usuario = Usuario::where('correo', $validated['correo'])->first();

        if ($usuario && Hash::check($validated['contraseña'], $usuario->contraseña)) {
            session([
                'usuario_id' => $usuario->id_usuario,
                'nombre' => $usuario->nombre,
                'apellido' => $usuario->apellido,
                'correo' => $usuario->correo,
                'rol' => $usuario->id_rol
            ]);

            // Redirección según rol
            if ($usuario->id_rol == 1) {
                return redirect()->route('admin.productos')->with('success', 'Bienvenido administrador.');
            } else {
                return redirect()->route('cliente.catalogo')->with('success', 'Bienvenido a D’Nokali.');
            }
        }

        return back()->withErrors(['correo' => 'Credenciales incorrectas'])->withInput();
    }

    // 🔹 Cerrar sesión
    public function logout(Request $request)
    {
        $request->session()->flush();         
        $request->session()->invalidate();    
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}
