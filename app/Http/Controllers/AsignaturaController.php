<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Asignatura;

class AsignaturaController extends Controller
{
    // Método crear: inserta uno o más registros (aquí 1 registro desde Request)
    public function crear(Request $request)
    {
        // Validación simple
        $data = $request->validate([
            'nombre' => 'required|string',
            'nivel' => 'required|string',
        ]);

        $asig = Asignatura::create($data);

        // Retornamos JSON con el registro creado
        return response()->json(['mensaje' => 'Asignatura creada', 'asignatura' => $asig], 201);
    }

    // Método listar: devuelve todos los registros en JSON
    public function listar()
    {
        $asignaturas = Asignatura::all();
        return response()->json($asignaturas);
    }

    // (Opcional) método para mostrar la vista con el listado
    public function vistaListar()
    {
        $asignaturas = Asignatura::all();
        return view('asignaturas.index', compact('asignaturas'));
    }
}
