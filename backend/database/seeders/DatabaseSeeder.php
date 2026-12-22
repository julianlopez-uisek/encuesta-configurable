<?php
namespace Database\Seeders;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\Pregunta;
use App\Models\User;
class DatabaseSeeder extends Seeder {
    public function run(): void {
        User::factory()->create(['name'=>'Administrador demo','email'=>'admin@rumbo.test','password'=>Hash::make('password')]);
        foreach([
            ['texto'=>'¿Qué problema concreto quieres resolver con tu negocio?','activa'=>true,'obligatoria'=>true],
            ['texto'=>'¿Quién sería la primera persona que compraría tu solución?','activa'=>true,'obligatoria'=>true],
            ['texto'=>'¿Qué recurso necesitas validar antes de invertir?','activa'=>true,'obligatoria'=>false],
        ] as $pregunta) Pregunta::create($pregunta);
    }
}
