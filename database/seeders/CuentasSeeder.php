<?php

namespace Database\Seeders;

use App\Models\User;
use DB;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Str;

class CuentasSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
         // Buscar usuarios existentes
        $benjamin = User::where('email', 'benuserxxx@gmail.com')->first();
        $flor = User::where('email', 'floruserxxx@gmail.com')->first();

        if (!$benjamin || !$flor) {
            $this->command->warn('⚠️ Asegúrate de ejecutar primero UsersTableSeeder.');
            return;
        }

        // Crear cuenta principal
        $cuentaId = DB::table('cuentas')->insertGetId([
            'uuid' => (string) Str::uuid(),
            'nombre' => 'Cuenta Principal',
            'descripcion' => 'Cuenta principal de Véndalo App',
            'plan' => 'gratis',
            'fecha_apertura' => now(),
            'estado' => 'activa',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // Asociar usuarios a la cuenta
        DB::table('cuenta_usuario')->insert([
            [
                'cuenta_id' => $cuentaId,
                'user_id' => $benjamin->id,
                'tipo' => 'dueño',
                'activo' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'cuenta_id' => $cuentaId,
                'user_id' => $flor->id,
                'tipo' => 'administrador',
                'activo' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
