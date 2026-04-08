<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <link rel="icon" href="{{ asset('images/4.png') }}" type="image/x-icon">
    <title>MAAS Manutenção — Solicitação de Serviço</title>
    <link href="{{ asset('css/controledeSS.css') }}" rel="stylesheet" />
</head>
<body>
    <header class="header-maas">
        <div class="branding">
            <div class="logo">
                <img class="logo-img" src="{{ asset('images/4.png') }}" alt="Maas Logo">
            </div>
            <div>
                <div class="title">Gerenciamento — Solicitação de Serviço</div>
                <div class="subtitle">Abertura e Fechamento (Homologação)</div>
            </div>    
            <div class="user-profile" style="display: flex; align-items: center; gap: 15px; margin-left: auto;">
                <span id="lblNomeUsuario" style="font-weight: 600; color: #ffffff;">👤 Olá, Admin Teste</span>
                <a href="{{ route('hub') }}" style="font-size: 13px; color: #ef4444; text-decoration: none; font-weight: bold;">Voltar ao HUB</a>
            </div>       
        </div>
    </header>
        
    <div class="container">
        <form action="{{ route('ss.store') }}" method="POST">
            @csrf
            <main class="layout">
                <section class="card">
                    <h1>1° Informações do Veículo</h1>
                    <div class="grid">
                        <div class="col-3">
                            <label for="txtstatusSS">Status da S.S</label>
                            <input type="text" id="txtstatusSS" name="status_ss" value="ABERTA" readonly class="readonly-field" style="font-weight: bold; color: #22c55e;">
                        </div>
                        <div class="col-3">
                            <label class="req" for="txtNumSS">Solicitação de Serviço</label>
                            <div class="inline">
                                <input id="txtNumSS" name="numero_ss" type="text" placeholder="Nº da S.S" />
                                <button id="btnNovaSS" type="button" class="btn-success btn-small" title="Nova S.S">+</button>
                                <button type="button" id="btnVerOcorrencia" class="btn-ocorrencia" title="Ocorrências Pendentes">📋</button>
                            </div>
                        </div>

                        <div class="col-3">
                            <label class="req" for="txtPlacaSS">Prefixo</label>
                            <div class="inline">
                                <input id="txtPlacaSS" name="identificacao_veiculo" type="text" placeholder="Ex: Prefixo" >
                                <button id="btnBuscarPlacaSS" type="button" class="btn-primary btn-icon">🔍</button>
                            </div>
                        </div>

                        <div class="col-3">
                            <label class="req" for="txtKMSS">Km do Ativo</label>
                            <input id="txtKMSS" name="km_atual" type="text" placeholder="Km Atual"/>
                        </div>
                   
                        <div class="col-3">
                           <label>Nome do Bem</label>
                           <input id="txtNomeBemSS" type="text" class="readonly-field" placeholder="Nome do Bem" readonly/>
                        </div>

                        <div class="col-3">
                            <label>Status Veículo</label>
                            <input id="txtStatusSS" type="text" class="readonly-field" placeholder="Status do Veículo" readonly/>
                        </div>
                    </div>
                </section>

                <section class="card">
                    <h1>2° Descrição do Defeito e Manutenção</h1>
                    <div class="grid">
                        <div class="col-4">
                            <label class="req" for="cboTipoManutencaoSS">Tipo de Manutenção</label>
                            <select id="cboTipoManutencaoSS" name="servico">
                                <option value="">Selecione</option>
                                <option value="Corretiva">Corretiva</option>
                                <option value="Preventiva">Preventiva</option>
                                <option value="Preditiva">Preditiva</option>
                                <option value="Garantia">Garantia</option>
                            </select>
                        </div>

                        <div class="col-8">
                            <label class="req" for="txtDescricaoSS">Defeito Relatado</label>
                            <textarea id="txtDescricaoSS" name="defeito_relatado" placeholder="Descreva o problema..." rows="4"></textarea>
                        </div>
                    </div>
                </section>

                <div class="actions-footer">
                    <button id="btnGravarSS" type="submit" class="btn-gerar">⚙️ Gerar S.S</button>
                </div>
            </main>
        </form>
    </div>

    <div id="modalOcorrenciaPendentes" class="modal-overlay" style="display: none;">
        <div class="modal-content" style="max-width: 800px;">
            <header class="modal-header"><h2>Ocorrências Pendentes</h2><button id="btnFecharModalOcorrencia" class="btn-close">&times;</button></header>
            <div class="modal-body"><table class="table-maas"><tbody id="tabelaOcorrenciaPendentes"></tbody></table></div>
        </div>
    </div>

    <script type="module" src="{{ asset('js/controledeSS.js') }}"></script>
</body>
</html>