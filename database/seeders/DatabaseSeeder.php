<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('tipo_de_documento')->insert([
            ['Descripcion' => 'DNI'],
            ['Descripcion' => 'RUC'],
            ['Descripcion' => 'CE'],
            ['Descripcion' => 'PASAPORTE'],
        ]);

        DB::table('ciudad')->insert([
            ['Nombre_ciudad' => 'Arequipa'],
            ['Nombre_ciudad' => 'Lima'],
            ['Nombre_ciudad' => 'Cusco'],
            ['Nombre_ciudad' => 'Tacna'],
        ]);

        DB::table('tipo_articulo')->insert([
            ['descripcion_articulo' => 'Electrónica'],
            ['descripcion_articulo' => 'Abarrotes'],
            ['descripcion_articulo' => 'Ferretería'],
            ['descripcion_articulo' => 'Oficina'],
        ]);

        DB::table('forma_de_pago')->insert([
            ['Descripcion_formapago' => 'Efectivo'],
            ['Descripcion_formapago' => 'Tarjeta Débito'],
            ['Descripcion_formapago' => 'Tarjeta Crédito'],
            ['Descripcion_formapago' => 'Transferencia'],
        ]);
    }
}