<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Asignatura;

class AsignaturasSeeder extends Seeder
{
    public function run()
    {
        Asignatura::create(['nombre' => 'Matemáticas', 'nivel' => 'Intermedio']);
        Asignatura::create(['nombre' => 'Programación', 'nivel' => 'Inicial']);
        Asignatura::create(['nombre' => 'Física', 'nivel' => 'Avanzado']);
    }
}
