<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Http\Request;

class AuthController extends Controller
{
    public function login(Request $request)
    {
        try {
            $request->validate([
                'email' => 'required|email',
                'password' => 'required|string|min:6',
            ]);

            $user = User::where('email', $request->email)->first();

            if (!$user || !Hash::check($request->password, $user->password)) {
                return response()->json([
                    'success' => false,
                    'message' => 'Credenciales inválidas',
                ], 401);
            }

            $token = $user->createToken('api_token')->plainTextToken;

            // Cargar relaciones con cuentas
            $user->load(['cuentas']);

            return response()->json([
                'success' => true,
                'token' => $token,
                'user' => [
                    'id' => $user->id,
                    'name' => $user->name,
                    'email' => $user->email,
                    'cuentas' => $user->cuentas->map(function ($cuenta) {
                        return [
                            'id' => $cuenta->id,
                            'uuid' => $cuenta->uuid,
                            'nombre' => $cuenta->nombre,
                            'descripcion' => $cuenta->descripcion,
                            'plan' => $cuenta->plan,
                            'estado' => $cuenta->estado,
                            'rol' => $cuenta->pivot->tipo, // desde la tabla pivote
                        ];
                    }),
                ],
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error interno: ' . $e->getMessage(),
            ], 500);
        }
    }

}
