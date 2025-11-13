<?php
namespace Database\Seeders;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Database\Seeders\FixEncuestaTypeSeeder; // Importar
use Database\Seeders\RespuestaHorasSuenoSeeder; // Importar
use Database\Seeders\EncuestaCuantitativaSeeder; // Importar
use Database\Seeders\EncuestaCualitativaSeeder; // Importar

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
       

    $this->call([
        \Database\Seeders\EncuestaSeeder::class, // Debe ir primero
        \Database\Seeders\RespuestaFinSemanaSeeder::class, // Debe ir segundo
        RespuestaHorasSuenoSeeder::class, // Debe ir tercero
        FixEncuestaTypeSeeder::class, // Debe ir
        EncuestaCualitativaSeeder::class,
        EncuestaCuantitativaSeeder::class,
    ]);
}
}