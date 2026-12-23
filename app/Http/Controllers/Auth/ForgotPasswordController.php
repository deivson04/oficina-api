<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Log;
use Carbon\Carbon;

class ForgotPasswordController extends Controller
{
    // 1. Pedido de recuperação (Gera o Token)
    public function sendResetLink(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
        ]);

        $user = User::where('email', $request->email)->first();
       
        if(!$user) {
            return response()->json(['message' => 'Email não encontrado.'], 404);
        } else {
            // Gera uma string aleatória para servir de token
        $token = Str::random(60);

        // Guarda ou atualiza o token na tabela padrão do Laravel
        DB::table('password_reset_tokens')->updateOrInsert(
            ['email' => $request->email],
            [
                'token' => Hash::make($token),
                'created_at' => now(),
            ]
        );

         if (app()->environment('local')) {
        Log::info('Token de recuperação: ' . $token);
    }
     }
        // Retorna o token na resposta JSON para facilitar o teste no React/Postman
        return response()->json([
            'message' => 'Se este e-mail estiver cadastrado, enviaremos as instruções para redefinir a senha.',
           
        ], 200);
    }

    // 2. Redefinição efetiva da Senha
    public function resetPassword(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'token' => 'required|string',
            'password' => 'required|string|min:8|confirmed', // Espera password_confirmation no request
        ]);

        $user = User::where('email', $request->email)->first();

        $record = DB::table('password_reset_tokens')
            ->where('email', $request->email)
            ->first();

        // Valida se o token existe e se bate com o hash guardado
        if (!$user || !$record || !Hash::check($request->token, $record->token)) {
            return response()->json(['message' => 'Token de recuperação inválido ou expirado.'], 400);
        }

        // Atualiza a senha do utilizador
        $user = User::where('email', $request->email)->first();
        $user->password = Hash::make($request->password);
        $user->save();

        $tokenExpirado = !$record->created_at
        || Carbon::parse($record->created_at)->addMinutes(60)->isPast();

        if ($tokenExpirado) {
        // Elimina o token usado para não ser reutilizado    
        DB::table('password_reset_tokens')
        ->where('email', $request->email)
        ->delete();
            
        return response()->json([
                'message' => 'Token de recuperação expirado.'], 400);
        }

        // Troca a senha, apaga o token usado e revoga as sessões antigas
        $user->password = Hash::make($request->password);
        $user->save();

        DB::table('password_reset_tokens')
        ->where('email', $user->email)
        ->delete();

        $user->tokens()->delete();
        
        
    }
}
