<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class OSController extends Controller
{
    public function index() {
        return view('os.form');
    }

    public function salvar(Request $request) {
        // Salva os dados principais que vêm do formulário
        DB::table('Ordens_Servico')->updateOrInsert(
            ['numero_sequencial' => $request->numero_sequencial],
            [
                'prefixo_veiculo' => $request->prefixo_veiculo,
                'km_atual' => $request->km_atual,
                'defeito_relatado' => $request->defeito_relatado,
                'numero_ss' => $request->numero_ss,
                'link_documentos' => $request->link_documentos,
                'is_dano_severo' => $request->has('is_dano_severo'),
                'status' => $request->status ?? 'ABERTA',
                'updated_at' => now()
            ]
        );

        return response()->json(['success' => true]);
    }
}