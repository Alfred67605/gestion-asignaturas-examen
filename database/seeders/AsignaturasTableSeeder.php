<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Asignatura;

class AsignaturasTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     * Inserta registros de ejemplo en la tabla asignaturas.
     */
    public function run(): void
    {
        // Crear registros de asignaturas usando el modelo Eloquent
        Asignatura::create([
            'nombre' => 'Programación I',
            'nivel' => 'Básico'
        ]);

        Asignatura::create([
            'nombre' => 'Estructuras de Datos',
            'nivel' => 'Intermedio'
        ]);

        Asignatura::create([
            'nombre' => 'Bases de Datos',
            'nivel' => 'Intermedio'
        ]);
    }
}
