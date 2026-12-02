<?php

namespace App\Http\Controllers;

use App\Models\Lugar;
use Illuminate\Http\Request;

class LugarController extends Controller
{
    public function index()
    {
        $lugares = Lugar::todos();

        return view('lugares.index', compact('lugares'));
    }

    public function show(int $id)
    {
        $lugar = Lugar::buscar($id);
        abort_if(! $lugar, 404);

        return view('lugares.show', compact('lugar'));
    }

    public function contacto(Request $request, int $id)
    {
        abort_if(! Lugar::buscar($id), 404);

        $datos = $request->validate([
            'nombre'  => 'required|string|max:100',
            'email'   => 'required|email',
            'mensaje' => 'required|string|max:1000',
        ]);

        $datos['lugar_id'] = $id;
        $datos['fecha'] = now()->toDateTimeString();

        Lugar::guardarContacto($datos);

        return redirect()
            ->route('lugares.show', $id)
            ->with('exito', '¡Gracias! Recibimos tu solicitud de información.');
    }
}