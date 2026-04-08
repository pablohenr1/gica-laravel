<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SSController extends Controller
{
    public function index() {
        return view('ss.form');
    }

    public function store(Request $request) {
        // O PHP processa o salvamento aqui
        DB::table('Solicitacao_Servicos')->insert([
            'numero_ss' => $request->numero_ss,
            'identificacao_veiculo' => $request->identificacao_veiculo,
            'km_atual' => $request->km_atual,
            'servico' => $request->servico,
            'defeito_relatado' => $request->defeito_relatado,
            'status_ss' => 'ABERTA',
            'usuario_abertura' => 'Admin Teste',
            'data_abertura' => now()
        ]);

        return redirect()->back()->with('success', 'S.S. gerada com sucesso!');
    }
}