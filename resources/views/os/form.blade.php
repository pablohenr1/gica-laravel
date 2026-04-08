<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <link rel="icon" href="{{ asset('images/4.png') }}" type="image/x-icon">
    <title>MAAS Manutenção — Ordem de Serviço</title>
    <link href="{{ asset('css/ordemdeservico.css') }}" rel="stylesheet" />
</head>
<body>
    
    <header class="header-maas">
        <div class="branding">
            <div class="logo">
                <img class="logo-img" src="{{ asset('images/4.png') }}" alt="Maas Logo">
            </div>
            <div>
                <div class="title">Gerenciamento — Ordem de Serviço</div>
                <div class="subtitle">Abertura, Alteração e Fechamento</div>   
            </div>
            
            <div class="user-profile" style="display: flex; align-items: center; gap: 20px; margin-left: auto;">
                <span id="lblNomeUsuario" style="font-weight: 600; color: #ffffff;">👤 Olá, {{ session('usuario')->nome ?? 'Admin Teste' }}</span>
                <a href="{{ route('hub') }}" style="font-size: 13px; color: #ef4444; text-decoration: none; font-weight: bold;">Voltar ao HUB</a>
            </div>       
            </div>  
        </div>
    </header>

    <div class="container">
        <form id="formOSPrincipal" action="{{ route('os.store') }}" method="POST">
            @csrf
            <div class="layout">
                <main class="stack">
                    
                    <section class="card">
                        <h2>1. Registro da O.S</h2>
                        <p class="help">Dados de rastreabilidade e origem da ocorrência.</p>
                        <div class="grid">
                            <div class="col-3">
                                <label>Status Atual</label>
                                <span id="badgeStatusTopo" class="badge badge-gray">NOVA</span>
                            </div>                        
                            <div class="col-3">
                                <label class="req" for="txtNumOS">Nº da O.S</label>
                                <div class="inline">
                                    <input id="txtNumOS" name="numero_sequencial" type="text" placeholder="Crie + ou Pesquise" required/>
                                    <button id="btnNovaOS" type="button" class="btn-small" style="background-color: var(--success);">+</button>
                                </div>
                            </div>
                            <div class="col-3">
                                <label for="txtNumSS">S.S de Origem</label>
                                <div class="inline">
                                    <input id="txtNumSS" name="numero_ss" type="text" placeholder="Nenhuma" readonly class="readonly-field" />
                                    <button id="btnAbrirModalSS" type="button" class="btn-small" style="background-color: var(--header-maas);">📋</button>
                                </div>
                            </div>
                            <div class="col-3">
                                <label>Data de Abertura</label>
                                <input type="text" id="txtDataAbertura" class="form-control readonly-field" readonly>
                            </div>
                            <div class="col-3">
                                <label class="btn-toggle-large" id="lblDanoSevero">
                                    <input type="checkbox" id="chkDanoSevero" name="is_dano_severo" value="1"> 🚨 Dano Severo
                                </label>
                            </div>
                        </div>
                    </section>

                    <section class="card">
                        <h2>2. Informações do Ativo (Veículo)</h2>
                        <div class="grid">
                            <div class="col-3"><label class="req">Prefixo</label><input id="txtPrefixo" name="prefixo_veiculo" type="text" required /></div>
                            <div class="col-3"><label>Placa</label><input id="txtPlaca" type="text" readonly class="readonly-field" /></div>
                            <div class="col-3"><label>Km Atual</label><input id="numKm" name="km_atual" type="number" required /></div>
                        </div>
                    </section>

                    <section class="card">
                        <h2>3. Diagnóstico e Classificação</h2>
                        <div class="grid">
                            <div class="col-8">
                                <label class="req">Defeito Relatado</label>
                                <textarea id="txtDefeito" name="defeito_relatado"></textarea>
                            </div>
                            <div class="col-4">
                                <label class="req">Tipo de Manutenção</label>
                                <select id="cboTipoServico" name="tipo_manutencao">
                                    <option value="Corretiva">Corretiva</option>
                                    <option value="Preventiva">Preventiva</option>
                                </select>
                            </div>
                        </div>
                    </section>

                    <section class="card" id="secEncaminhamento">
                        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 10px;">
                            <h2>4. Encaminhamento</h2>
                            <div class="actions">
                                <button type="button" id="btnNovoEncaminhamento" class="btn-outline-dark">+ Novo</button>
                                <button type="button" id="btnSalvarEncaminhamento" class="btn-success">💾 Salvar</button>
                            </div>
                        </div>
                        <div class="table-wrapper">
                            <table class="table-maas table-historico">
                                <thead><tr><th>Nº Enc.</th><th>Tarefa</th><th>Etapa</th><th>Ações</th></tr></thead>
                                <tbody id="corpoHistoricoEnc"></tbody>
                            </table>
                        </div>
                    </section>

                    <section class="card" id="secInsumos">
                        <h2>5. Insumos (Peças, Serviços & Mão de Obra)</h2>
                        <div class="grid insumo-form">
                            <div class="col-2"><label>Cód. Item</label><div style="display: flex; gap: 2px;"><input type="text" id="txtCodInsumo"><button type="button" id="btnLupaInsumo" class="btn-ghost btn-icon">🔍</button></div></div>
                            <div class="col-4"><label>Descrição</label><input id="txtDescInsumo" type="text" readonly class="readonly-field" /></div>
                            <div class="col-2"><label>Qtd</label><input id="numQtdInsumoLinha" type="text" value="1" /></div>
                            <div class="col-2"><label>Custo</label><input id="numValorInsumo" type="number" step="0.01" /></div>
                            <div class="col-2" style="display: flex; align-items: flex-end;"><button type="button" id="btnAdicionarInsumo" class="btn-primary w-100">Adicionar</button></div>
                        </div>
                        <table class="table-maas mt-15">
                            <thead><tr><th>Tipo</th><th>Cód</th><th>Descrição</th><th>Total</th><th>Ação</th></tr></thead>
                            <tbody id="listaItensOS"></tbody>
                        </table>
                    </section>

                    <section class="card" id="secValidacao">
                        <h2>6. Validação e Anexos</h2>
                        <label>📎 Link OneDrive</label>
                        <input type="url" id="txtLinkDocumentos" name="link_documentos" placeholder="Cole o link aqui...">
                    </section>

                    <section class="card bg-light">
                        <div class="actions">
                            <button id="btnSalvarOS" type="button" class="btn-primary">💾 Salvar O.S no Laravel</button>
                            <button id="btnFinalizarOS" type="button" class="btn-success">✅ Finalizar O.S</button>
                        </div>
                    </section>
                </main>

                <aside class="card summary">
                    <h2>Resumo da O.S</h2>
                    <div class="row"><span>Status</span><span id="lblStatus" class="badge">NOVA</span></div>
                    <div class="row"><span>Nº O.S</span><span id="lblResumoOS" class="badge badge-blue">—</span></div>
                    <hr class="divider"/>
                    <div class="row"><span>M.O.</span><span id="lblCustoMO">R$ 0,00</span></div>
                    <div class="row"><span>Peças</span><span id="lblCustoPecas">R$ 0,00</span></div>
                    <div class="row total mt-15"><span>Total</span><span id="lblCustoTotal">R$ 0,00</span></div>
                </aside>
            </div>
        </form>
    </div>

    <div id="modalSS" class="modal-overlay hidden">
        <div class="modal-content"><div class="modal-header"><h3>S.S Pendentes</h3><button id="btnFecharModalSS" class="btn-close">&times;</button></div>
        <div class="modal-body"><table class="table-maas"><thead><tr><th>Nº S.S</th><th>Prefixo</th><th>Ação</th></tr></thead><tbody id="tabelaSS"></tbody></table></div></div>
    </div>

    <div id="modalInsumos" class="modal-overlay hidden">
        <div class="modal-content"><div class="modal-header"><h3>Consulta Insumos</h3></div><div class="modal-body"><input type="text" id="txtBuscaInsumo" placeholder="Pesquisar..."><table class="table-maas"><tbody id="listaBuscaInsumos"></tbody></table><button id="btnConfirmarInsumoModal" class="btn-primary">OK</button></div></div>
    </div>

    <script type="module" src="{{ asset('js/ordemdeservico.js') }}"></script>
</body>
</html>