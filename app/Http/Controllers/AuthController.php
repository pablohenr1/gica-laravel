<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class AuthController extends Controller
{
    public function showLogin() {
        return view('auth.login');
    }

    public function login(Request $request) {
        $credentials = $request->validate([
            'email' => 'required',
            'password' => 'required',
        ]);

        // 🚀 Aqui simulamos a busca que o seu JS fazia no Supabase
        // Quando conectarmos seu banco real, o Auth::attempt fará isso sozinho
        $usuario = DB::table('Usuarios')
            ->where('email', $request->email)
            ->where('senha', $request->password) // No Laravel real usaremos hash
            ->first();

        if ($usuario) {
            // Salva os dados na Sessão do Servidor (substitui o localStorage)
            session(['usuario' => $usuario]);

            // O Roteador Inteligente (Seu JS convertido para PHP)
            if ($usuario->grupo === 'BRT') {
                return redirect('/ocorrencia-brt');
            } 
            
            if ($usuario->grupo === 'Maas') {
                if ($usuario->subgrupo === 'Manutencao') {
                    return redirect('/ordem-servico');
                } 
                return redirect('/controle-ss');
            }
        }

        return back()->withErrors(['erro' => 'E-mail ou senha incorretos.']);
    }
}