<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Asignatura;
use Illuminate\Http\JsonResponse;

class AsignaturaController extends Controller
{
    /**
     * Crear uno o varios registros de asignaturas.
     * 
     * Formato de entrada esperado:
     * - Para un solo registro: { "nombre": "...", "nivel": "..." }
     * - Para múltiples registros: { "asignaturas": [{ "nombre": "...", "nivel": "..." }, ...] }
     *
     * @param Request $request
     * @return JsonResponse
     */
    public function crear(Request $request): JsonResponse
    {
        // Verificar si se envían múltiples asignaturas
        if ($request->has('asignaturas') && is_array($request->asignaturas)) {
            // Validar cada asignatura en el array
            $request->validate([
                'asignaturas' => 'required|array',
                'asignaturas.*.nombre' => 'required|string|max:255',
                'asignaturas.*.nivel' => 'required|string|max:255',
            ]);

            $asignaturasCreadas = [];

            foreach ($request->asignaturas as $asignaturaData) {
                $asignatura = Asignatura::create([
                    'nombre' => $asignaturaData['nombre'],
                    'nivel' => $asignaturaData['nivel'],
                ]);
                $asignaturasCreadas[] = $asignatura;
            }

            return response()->json([
                'mensaje' => 'Asignaturas creadas exitosamente',
                'cantidad' => count($asignaturasCreadas),
                'asignaturas' => $asignaturasCreadas
            ], 201);
        }

        // Crear un solo registro
        $request->validate([
            'nombre' => 'required|string|max:255',
            'nivel' => 'required|string|max:255',
        ]);

        $asignatura = Asignatura::create([
            'nombre' => $request->nombre,
            'nivel' => $request->nivel,
        ]);

        return response()->json([
            'mensaje' => 'Asignatura creada exitosamente',
            'asignatura' => $asignatura
        ], 201);
    }

    /**
     * Listar todas las asignaturas.
     *
     * @return JsonResponse
     */
    public function listar(): JsonResponse
    {
        $asignaturas = Asignatura::all();

        return response()->json([
            'total' => $asignaturas->count(),
            'asignaturas' => $asignaturas
        ], 200);
    }
}
