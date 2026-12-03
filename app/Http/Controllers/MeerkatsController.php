<?php

namespace App\Http\Controllers;

use App\Models\UsuarioMeerkats;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class MeerkatsController extends Controller
{
    public function loginForm()
    {
        return Auth::check() ? redirect()->route('inicio') : view('meerkats-login');
    }

    public function login(Request $request)
    {
        abort_if(Auth::check(), 403);

        $datos = $request->validate([
            'user' => ['required', 'string', 'max:50'],
            'password' => ['required', 'string', 'max:255'],
        ]);

        $usuario = UsuarioMeerkats::find($datos['user']);
        if (!$usuario || !password_verify($datos['password'], $usuario->pass)) {
            return back()->withErrors(['user' => 'Usuario o contraseña incorrectos.'])
                ->withInput($request->only('user'));
        }

        Auth::login($usuario);
        $request->session()->regenerate();

        return redirect()->intended(route('inicio'));
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('inicio');
    }

    public function form(Request $request)
    {
        abort_unless((int) $request->user()->bandera === 0, 403);

        return view('meerkats-solicitud', [
            'zonas' => DB::table('zonas')->orderBy('nombre_zona')->get(),
            'tipos' => DB::table('tipos_mandado')->orderBy('nombre_tipo')->get(),
        ]);
    }

    public function store(Request $request)
    {
        abort_unless((int) $request->user()->bandera === 0, 403);

        $datos = $request->validate([
            'id_zona' => ['required', 'integer', 'exists:zonas,id_zona'],
            'id_tipo' => ['required', 'integer', 'exists:tipos_mandado,id_tipo'],
            'nombre_contacto' => ['required', 'string', 'min:2', 'max:254'],
            'telefono_contacto' => ['required', 'regex:/^[0-9]{10}$/'],
            'origen' => ['required', 'string', 'max:1000'],
            'metodo_pago' => ['required', 'in:Efectivo,Transferencia'],
        ]);

        $id = DB::table('solicitudes')->insertGetId($datos + ['estado' => 'Pendiente'], 'id_envio');

        return redirect()->route('solicitud')->with('folio', $id);
    }
}
