<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Abertura de Ocorrências - BRT (TESTE)</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('css/form.css') }}">
</head>
<body>

    <div class="container">
        <header>
            <div class="header-text">
                <h1>Ocorrências</h1>
                <div class="user-profile">
                    <span id="lblNomeUsuario">👤 Olá, Usuário Teste</span>
                    <a href="{{ route('hub') }}" style="color: #ef4444; font-weight: bold;">Voltar ao HUB</a>
                </div>  
            </div>
        </header>

        <form action="{{ route('ocorrencia.store') }}" method="POST">
            @csrf <div class="card">
                <div class="card-title">1º Informações do Veículo</div>
                <div class="row">
                    <div class="col">
                        <label>Nº da Ocorrência</label>
                        <div class="input-group">
                            <input type="text" id="txtNumOcorrencia" name="num_ocorrencia" placeholder="Nº da O.C">
                            <button type="button" id="btnNovaOcorrencia" class="action-btn green-btn"><i class="fas fa-plus"></i></button>
                        </div>
                        <label>Prefixo / Placa</label>
                        <div class="input-group">
                            <input type="text" id="txtPrefixoOcorrencia" name="prefixo_veiculo" placeholder="Prefixo">
                            <button type="button" id="btnBuscaPrefixoOcorrencia" class="action-btn green-btn"><i class="fas fa-search"></i></button>
                        </div>
                        <label>Km do Veículo</label>
                        <input type="text" name="km_atual" placeholder="Km Atual">
                    </div>
                    <div class="col">
                        <label>Nome do Bem</label>
                        <input type="text" id="txtNomeBemOcorrencia" readonly class="readonly-field">
                        <label>Contato</label>
                        <input type="text" name="contato" placeholder="Informe o Contato">
                    </div>
                </div>
            </div>

            <div class="card">
                <div class="card-title">2º Defeito Relatado</div>
                <div class="row">
                    <div class="col">
                        <label>Locais Constantes</label>
                        <select name="locais_constantes">
                            <option value="Garagem-Maas">Garagem - Maas</option>
                            <option value="Garagem-BRT">Garagem - BRT</option>
                        </select>
                    </div>
                    <div class="col">
                        <label>Descrição do Defeito</label>
                        <textarea name="defeito_relatado" style="height: 100px;"></textarea>
                    </div>
                </div>
            </div>

            <div class="btn-submit-container">
                <button type="submit" class="btn-submit">Salvar no Banco Laravel 📋</button>
            </div>
        </form>
    </div>

    <div id="modalBuscaVeiculo" class="modal-overlay" style="display:none;">
        <div class="modal-content">
            <header class="modal-header"><h2>Buscar Veículo</h2><button id="btnFecharModalVeiculo">&times;</button></header>
            <div class="modal-body">
                <input type="text" id="txtPesquisaModalVeiculo" placeholder="Digite prefixo...">
                <table class="table-maas">
                    <tbody id="tabelaResultadosVeiculos"></tbody>
                </table>
            </div>
        </div>
    </div>

    <script type="module" src="{{ asset('js/ocorrencia.js') }}"></script>
</body>
</html>