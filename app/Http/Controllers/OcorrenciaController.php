<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class OcorrenciaController extends Controller
{
    public function index() {
        return view('auth.ocorrencia.form');
    }

    public function store(Request $request) {
        // Validação básica
        $request->validate([
            'prefixo_veiculo' => 'required',
            'km_atual' => 'required|numeric',
            'defeito_relatado' => 'required',
        ]);

        // Grava no banco usando a lógica do seu JS original
       DB::table('Ocorrencia')->insert([
        'num_ocorrencia' => $request->num_ocorrencia,
        'prefixo_veiculo' => $request->prefixo_veiculo,
        'km_atual' => $request->km_atual,
        'defeito_relatado' => $request->defeito_relatado,
        'status' => 'Pendente',
        'usuario_abertura' => 'Teste Admin',
        'data_abertura' => now()
    ]);

    return redirect()->back()->with('success', 'Salvo com sucesso!');
}
}