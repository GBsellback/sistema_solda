<?php
// sistema_solda_agross/index.php
require_once 'config/Database.php';

$db = new Database();
$conn = $db->getConnection();

$stmtMaq = $conn->query("SELECT * FROM maquinas ORDER BY data_cadastro DESC");
$maquinas = $stmtMaq->fetchAll(PDO::FETCH_ASSOC);

// Busca todas as colunas dos parâmetros para montar o Gerenciador
$stmtParam = $conn->query("SELECT * FROM parametros_base");
$parametros = $stmtParam->fetchAll(PDO::FETCH_ASSOC);

// Ordenação Natural Decrescente (Garante que "10mm" fica acima de "8mm")
usort($parametros, function ($a, $b) {
    return strnatcasecmp($b['nome_configuracao'], $a['nome_configuracao']);
});
?>
<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Engenharia de Processos - Agross</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary: #1e40af;
            --primary-hover: #1e3a8a;
            --success: #16a34a;
            --success-hover: #15803d;
            --warning: #f59e0b;
            --danger: #dc2626;
            --bg: #f8fafc;
            --surface: #ffffff;
            --text-main: #0f172a;
            --text-muted: #64748b;
            --border: #e2e8f0;
        }

        body {
            font-family: 'Inter', sans-serif;
            background-color: var(--bg);
            margin: 0;
            padding: 0;
            color: var(--text-main);
        }

        .navbar {
            background: var(--surface);
            padding: 15px 30px;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.05);
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 1px solid var(--border);
        }

        .navbar h2 {
            margin: 0;
            font-weight: 700;
            color: var(--primary);
            letter-spacing: -0.5px;
        }

        .container {
            max-width: 1200px;
            margin: 40px auto;
            padding: 0 20px;
        }

        /* Toolbar e Busca */
        .toolbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
            gap: 15px;
        }

        .search-box {
            flex: 1;
            max-width: 400px;
        }

        .search-box input {
            width: 100%;
            padding: 10px 15px;
            border-radius: 8px;
            border: 1px solid var(--border);
            box-sizing: border-box;
        }

        /* Tabela Principal */
        .card-table {
            background: var(--surface);
            border-radius: 12px;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05);
            overflow: hidden;
            border: 1px solid var(--border);
        }

        table.main-table {
            width: 100%;
            border-collapse: collapse;
            text-align: left;
        }

        table.main-table th {
            background-color: #f1f5f9;
            padding: 16px 20px;
            font-size: 0.85em;
            text-transform: uppercase;
            color: var(--text-muted);
            border-bottom: 1px solid var(--border);
        }

        table.main-table td {
            padding: 16px 20px;
            border-bottom: 1px solid var(--border);
            font-size: 0.95em;
            vertical-align: middle;
        }

        table.main-table tbody tr.master-row {
            cursor: pointer;
            transition: all 0.2s;
        }

        table.main-table tbody tr.master-row:hover {
            background-color: #f8fafc;
            box-shadow: inset 4px 0 0 var(--primary);
        }

        .badge-id {
            background: #e2e8f0;
            color: #475569;
            padding: 4px 8px;
            border-radius: 6px;
            font-size: 0.85em;
            font-weight: 600;
        }

        /* Dashboard Interno */
        .dashboard-cards {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }

        .card {
            background: var(--surface);
            padding: 20px;
            border-radius: 10px;
            border: 1px solid var(--border);
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.05);
            position: relative;
            overflow: hidden;
        }

        .card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 4px;
            height: 100%;
            background: var(--primary);
        }

        .card.financeiro::before {
            background: var(--success);
        }

        .card.financeiro {
            background: #f0fdf4;
            border-color: #bbf7d0;
        }

        .card-title {
            font-size: 0.75em;
            font-weight: 700;
            color: var(--text-muted);
            text-transform: uppercase;
            margin-bottom: 8px;
        }

        .card-value {
            font-size: 1.7em;
            font-weight: 700;
            color: var(--text-main);
            display: flex;
            align-items: baseline;
            gap: 5px;
        }

        .card.financeiro .card-value {
            color: var(--success-hover);
        }

        /* Botões */
        .btn {
            padding: 8px 14px;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            font-weight: 600;
            font-size: 0.9em;
            transition: 0.2s;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 5px;
        }

        .btn-primary {
            background: var(--primary);
            color: #fff;
        }

        .btn-primary:hover {
            background: var(--primary-hover);
        }

        .btn-success {
            background: var(--success);
            color: #fff;
        }

        .btn-warning {
            background: var(--warning);
            color: #fff;
        }

        .btn-danger {
            background: var(--danger);
            color: #fff;
        }

        .btn-outline {
            background: var(--surface);
            border: 1px solid var(--border);
            color: var(--text-main);
        }

        .btn-sm {
            padding: 4px 10px;
            font-size: 0.8em;
        }

        /* Modais */
        .modal-overlay {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(15, 23, 42, 0.6);
            backdrop-filter: blur(4px);
            align-items: center;
            justify-content: center;
        }

        .modal-content {
            background: var(--surface);
            padding: 30px;
            border-radius: 12px;
            width: 100%;
            max-width: 550px;
            max-height: 90vh;
            overflow-y: auto;
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1);
        }

        .modal-content.large {
            max-width: 900px;
        }

        .modal-content.xlarge {
            max-width: 1100px;
        }

        .modal-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 25px;
        }

        .modal-header h3 {
            margin: 0;
            color: var(--text-main);
            font-size: 1.2em;
        }

        .btn-close {
            background: none;
            border: none;
            font-size: 1.5em;
            color: var(--text-muted);
            cursor: pointer;
            padding: 0;
        }

        /* Formulários */
        .form-group {
            margin-bottom: 15px;
        }

        .form-group label {
            display: block;
            margin-bottom: 6px;
            font-weight: 500;
            font-size: 0.9em;
        }

        .form-group input[type="text"],
        .form-group input[type="number"],
        .form-group select {
            width: 100%;
            padding: 10px;
            border: 1px solid var(--border);
            border-radius: 6px;
            box-sizing: border-box;
            background: #f8fafc;
        }

        .form-row {
            display: flex;
            gap: 15px;
        }

        .form-row .form-group {
            flex: 1;
        }

        /* Estatísticas e Badges */
        .conjunto-stats {
            display: flex;
            gap: 15px;
            background: #f1f5f9;
            padding: 8px 18px;
            border-radius: 8px;
            align-items: center;
            border: 1px solid var(--border);
            flex-wrap: wrap;
        }

        .stat-badge {
            font-size: 0.85em;
            color: var(--text-muted);
        }

        .stat-badge strong {
            color: var(--text-main);
            font-weight: 700;
            margin-left: 4px;
        }

        .stat-badge.cost {
            border-left: 2px solid var(--success);
            padding-left: 12px;
            margin-left: 5px;
        }

        .stat-badge.cost strong {
            color: var(--success-hover);
        }

        /* Tabelas Internas */
        .table-interna {
            width: 100%;
            border-collapse: collapse;
            font-size: 0.9em;
        }

        .table-interna th {
            background: #f8fafc;
            font-weight: 600;
            color: var(--text-muted);
            border-bottom: 1px solid var(--border);
            border-top: 1px solid var(--border);
            padding: 12px 24px;
            text-align: left;
        }

        .table-interna td {
            padding: 12px 24px;
            border-bottom: 1px solid var(--border);
        }

        /* Modais Tela Cheia */
        .modal-content.fullscreen {
            max-width: 96%;
            height: 92vh;
            display: flex;
            flex-direction: column;
            padding: 0;
            overflow: hidden;
        }

        .modal-header.sticky {
            padding: 20px 30px;
            border-bottom: 1px solid var(--border);
            background: #f8fafc;
            border-radius: 12px 12px 0 0;
            margin-bottom: 0;
        }

        .modal-body-scroll {
            padding: 30px;
            overflow-y: auto;
            flex: 1;
            background: var(--bg);
        }

        /* Listagem de Conjuntos Limpa */
        .conjunto-box-clean {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: 8px;
            padding: 15px 20px;
            margin-bottom: 15px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 20px;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.02);
            cursor: pointer;
            transition: all 0.2s ease;
        }

        .conjunto-box-clean:hover {
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.05);
            border-color: var(--primary);
        }

        .conjunto-checkbox {
            transform: scale(1.3);
            cursor: pointer;
            margin-right: 15px;
        }

        /* Ocultar elementos ao imprimir o relatório */
        @media print {
            body * {
                visibility: hidden;
            }

            #print-area,
            #print-area * {
                visibility: visible;
            }

            #print-area {
                position: absolute;
                left: 0;
                top: 0;
                width: 100%;
                padding: 0;
            }

            .no-print {
                display: none !important;
            }

            .dashboard-cards {
                grid-template-columns: repeat(4, 1fr) !important;
                gap: 10px;
            }

            .card {
                padding: 10px;
                border: 1px solid #ccc;
                box-shadow: none;
                break-inside: avoid;
            }
        }
    </style>
</head>

<body>

    <div class="navbar">
        <h2>Sistema <span style="font-weight: 400; color: var(--text-muted);">| Engenharia</span></h2>
        <button class="btn btn-outline" onclick="abrirModal('modal-lista-parametros')">Gerenciar Parâmetros /
            Gases</button>
    </div>

    <div class="container">
        <div class="toolbar">
            <div class="search-box">
                <input type="text" id="inputBusca" placeholder="Buscar máquina por código ou descrição..."
                    onkeyup="filtrarMaquinas()">
            </div>
            <button class="btn btn-primary" onclick="prepararNovaMaquina()">+ Novo Equipamento</button>
        </div>

        <div class="card-table">
            <table class="main-table">
                <thead>
                    <tr>
                        <th width="80">ID</th>
                        <th width="200">Equipamento</th>
                        <th>Descrição</th>
                        <th style="text-align: right;">Opções</th>
                    </tr>
                </thead>
                <tbody id="tabelaMaquinas">
                    <?php if (empty($maquinas)): ?>
                        <tr>
                            <td colspan="4" style="text-align:center; padding: 40px;">Nenhum equipamento cadastrado.</td>
                        </tr>
                    <?php endif; ?>
                    <?php foreach ($maquinas as $maq): ?>
                        <tr class="master-row" onclick="abrirDashboard(<?= $maq['id'] ?>)">
                            <td><span class="badge-id">#<?= $maq['id'] ?></span></td>
                            <td><strong
                                    style="color: var(--primary);"><?= htmlspecialchars($maq['codigo_maquina']) ?></strong>
                            </td>
                            <td><?= htmlspecialchars($maq['descricao']) ?></td>
                            <td>
                                <div style="display: flex; gap: 8px; justify-content: flex-end; align-items: center;">
                                    <button class="btn btn-warning btn-sm"
                                        onclick="event.stopPropagation(); prepararEdicaoMaquina(<?= $maq['id'] ?>, '<?= htmlspecialchars($maq['codigo_maquina']) ?>', '<?= htmlspecialchars($maq['descricao']) ?>')">Editar</button>
                                    <button class="btn btn-danger btn-sm"
                                        onclick="event.stopPropagation(); deletarRegistro('maquinas', <?= $maq['id'] ?>)">Excluir</button>
                                    <span
                                        style="margin-left: 10px; color: var(--primary); font-weight: 600; font-size: 0.9em;">Painel
                                        ⭷</span>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- ================= TELA FLUTUANTE: DETALHES DOS CARDS ================= -->
    <div class="modal-overlay" id="modal-info-card" style="z-index: 1080;">
        <div class="modal-content">
            <div class="modal-header">
                <h3 id="info_card_title"
                    style="color: var(--primary); margin: 0; display: flex; align-items: center; gap: 10px;"></h3>
                <button class="btn-close" onclick="fecharModal('modal-info-card')">&times;</button>
            </div>
            <div id="info_card_content"
                style="padding-top: 5px; color: var(--text-main); font-size: 1.05em; line-height: 1.6;"></div>
            <div style="margin-top: 30px; text-align: right; border-top: 1px solid var(--border); padding-top: 15px;">
                <button class="btn btn-primary" onclick="fecharModal('modal-info-card')">Fechar Painel</button>
            </div>
        </div>
    </div>

    <!-- ================= TELA FLUTUANTE 1: DASHBOARD DA MÁQUINA ================= -->
    <div class="modal-overlay" id="modal-dashboard" style="z-index: 1000;">
        <div class="modal-content fullscreen">
            <div class="modal-header sticky">
                <h3 id="dash_title">Carregando...</h3>
                <button class="btn-close" onclick="fecharModal('modal-dashboard')">&times;</button>
            </div>
            <!-- ÁREA ÚNICA DE ROLAGEM (Tudo rola junto agora) -->
            <div class="modal-body-scroll" style="padding-top: 20px; display: flex; flex-direction: column;">
                <div id="dash_top_content"></div>
                <div id="dash_list_content"></div>
            </div>
        </div>
    </div>

    <!-- ================= TELA FLUTUANTE 2: DETALHES DO SUBCONJUNTO ================= -->
    <div class="modal-overlay" id="modal-detalhes-conjunto" style="z-index: 1010;">
        <div class="modal-content large">
            <div class="modal-header">
                <h3 id="detalhes_conjunto_title">Detalhes da Peça</h3>
                <button class="btn-close" onclick="fecharModal('modal-detalhes-conjunto')">&times;</button>
            </div>

            <div style="display: flex; gap: 25px; flex-wrap: wrap;">
                <!-- Coluna Imagem -->
                <div
                    style="flex: 1; min-width: 300px; height: 380px; display: flex; align-items: center; justify-content: center; background: #f8fafc; border: 1px solid var(--border); border-radius: 8px; padding: 15px; box-sizing: border-box;">
                    <img id="detalhes_img" src=""
                        style="max-width: 100%; max-height: 100%; object-fit: contain; display: none;">
                    <div id="detalhes_no_img"
                        style="display: flex; flex-direction: column; align-items: center; justify-content: center; color: var(--text-muted);">
                        <span style="font-size: 2em; margin-bottom: 10px;">🖼️</span>
                        <span>Sem imagem anexada</span>
                    </div>
                </div>

                <!-- Coluna Informações e Custos -->
                <div style="flex: 1; min-width: 300px; display: flex; flex-direction: column; min-height: 380px;">
                    <div>
                        <h4
                            style="margin-top: 0; color: var(--text-main); font-size: 1.1em; border-bottom: 1px solid var(--border); padding-bottom: 10px;">
                            Resumo de Custos do Subconjunto</h4>
                        <div class="dashboard-cards"
                            style="grid-template-columns: 1fr 1fr; gap: 15px; margin-bottom: 20px;"
                            id="detalhes_stats_container"></div>
                    </div>
                    <!-- Botões -->
                    <div
                        style="margin-top: auto; display: flex; gap: 10px; padding-top: 15px; border-top: 1px solid var(--border); justify-content: flex-end;">
                        <button class="btn btn-warning" id="btn_detalhe_editar">Editar Imagem / Peça</button>
                        <button class="btn btn-primary" id="btn_detalhe_cordoes">Gerenciar Cordões</button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- ================= TELA FLUTUANTE 3: LISTA DE SOLDAS ================= -->
    <div class="modal-overlay" id="modal-lista-soldas" style="z-index: 1020;">
        <div class="modal-content large" style="max-height: 85vh; display:flex; flex-direction:column; padding:0;">
            <div class="modal-header sticky"
                style="flex-direction: column; align-items: stretch; gap: 15px; padding-bottom: 0; z-index: 10;">
                <div style="display: flex; justify-content: space-between; align-items: flex-start;">
                    <h3 id="soldas_title" style="margin: 0; line-height: 1.4;">Cordões de Solda</h3>
                    <button class="btn-close" onclick="fecharModal('modal-lista-soldas')">&times;</button>
                </div>
                <div id="soldas_top_fixed" style="padding-bottom: 15px;"></div>
            </div>
            <div class="modal-body-scroll" id="soldas_content" style="padding-top: 0;"></div>
        </div>
    </div>

    <!-- ================= TELA FLUTUANTE: RELATÓRIO SELECIONADO ================= -->
    <div class="modal-overlay" id="modal-relatorio" style="z-index: 1060;">
        <div class="modal-content xlarge" style="max-height: 90vh; display:flex; flex-direction:column; padding:0;">
            <div class="modal-header sticky no-print">
                <h3>Relatório de Conjuntos Selecionados</h3>
                <div>
                    <button class="btn btn-outline" onclick="window.print()">🖨️ Imprimir PDF</button>
                    <button class="btn-close" style="margin-left: 15px;"
                        onclick="fecharModal('modal-relatorio')">&times;</button>
                </div>
            </div>
            <div class="modal-body-scroll" id="print-area"></div>
        </div>
    </div>

    <!-- ================= MODAIS DE CADASTRO E CONFIGURAÇÕES ================= -->
    <div class="modal-overlay" id="modal-lista-parametros" style="z-index: 1020;">
        <div class="modal-content large">
            <div class="modal-header">
                <h3>Gerenciador de Parâmetros Base</h3>
                <div>
                    <button class="btn btn-primary btn-sm" onclick="prepararNovoParametro()">+ Nova
                        Configuração</button>
                    <button class="btn-close" style="margin-left: 15px;"
                        onclick="fecharModal('modal-lista-parametros')">&times;</button>
                </div>
            </div>
            <div style="border: 1px solid var(--border); border-radius: 8px; overflow: hidden;">
                <table class="table-interna">
                    <thead>
                        <tr>
                            <th>Nome da Configuração</th>
                            <th>Fator K</th>
                            <th>VAA / Gás</th>
                            <th>Ações</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($parametros)): ?>
                            <tr>
                                <td colspan="4" style="text-align:center;">Nenhum parâmetro cadastrado.</td>
                            </tr>
                        <?php endif; ?>
                        <?php foreach ($parametros as $p): ?>
                            <tr>
                                <td><strong><?= htmlspecialchars($p['nome_configuracao']) ?></strong><br><small>Arame
                                        Ø<?= $p['diametro_arame_mm'] ?>mm | Efic: <?= $p['eficiencia'] ?></small></td>
                                <td><?= $p['fator_k'] ?? '1.15' ?></td>
                                <td><?= $p['vaa_m_min'] ?> m/m<br><?= $p['vazao_gas_l_min'] ?> L/m</td>
                                <td>
                                    <button class="btn btn-warning btn-sm"
                                        onclick="prepararEdicaoParametro(<?= htmlspecialchars(json_encode($p)) ?>)">Editar</button>
                                    <button class="btn btn-danger btn-sm"
                                        onclick="deletarRegistro('parametros', <?= $p['id'] ?>)">Excluir</button>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="modal-overlay" id="modal-maquina" style="z-index: 1050;">
        <div class="modal-content">
            <div class="modal-header">
                <h3 id="titulo_modal_maquina">Novo Equipamento</h3>
                <button class="btn-close" onclick="fecharModal('modal-maquina')">&times;</button>
            </div>
            <form id="form-maquina" onsubmit="salvarDados(event, 'maquinas', 'form-maquina')">
                <input type="hidden" name="id" id="id_maquina_form">
                <div class="form-group"><label>Código</label><input type="text" name="codigo_maquina" id="input_cod_maq"
                        required></div>
                <div class="form-group"><label>Descrição Completa</label><input type="text" name="descricao"
                        id="input_desc_maq" required></div>
                <button type="submit" class="btn btn-primary" style="width:100%;">Salvar</button>
            </form>
        </div>
    </div>

    <div class="modal-overlay" id="modal-form-parametro" style="z-index: 1050;">
        <div class="modal-content">
            <div class="modal-header">
                <h3 id="titulo_modal_param">Tabela de Base de Parâmetros</h3>
                <button class="btn-close" onclick="fecharModal('modal-form-parametro')">&times;</button>
            </div>
            <form id="form-parametro" onsubmit="salvarDados(event, 'parametros', 'form-parametro')">
                <input type="hidden" name="id" id="id_param_form">
                <div class="form-group"><label>Nome da Configuração</label><input type="text" name="nome_configuracao"
                        required></div>
                <div class="form-row">
                    <div class="form-group"><label>Ø Arame (mm)</label><input type="number" step="0.01"
                            name="diametro_arame_mm" required></div>
                    <div class="form-group"><label>Eficiência (Ex: 0.90)</label><input type="number" step="0.01"
                            name="eficiencia" value="0.90" required></div>
                    <div class="form-group"><label>Fator K</label><input type="number" step="0.01" name="fator_k"
                            value="1.15" required></div>
                </div>
                <div class="form-row">
                    <div class="form-group"><label>Preço Arame (R$/kg)</label><input type="number" step="0.01"
                            name="preco_arame_kg" required></div>
                    <div class="form-group"><label>Preço Gás (R$/L)</label><input type="number" step="0.00001"
                            name="preco_gas_litro" placeholder="Ex: 0.02886" required></div>
                </div>
                <div class="form-row">
                    <div class="form-group"><label>VAA (m/min)</label><input type="number" step="0.01" name="vaa_m_min"
                            required></div>
                    <div class="form-group"><label>Vazão Gás (L/min)</label><input type="number" step="0.01"
                            name="vazao_gas_l_min" required></div>
                </div>
                <button type="submit" class="btn btn-primary" style="width:100%;">Salvar Registro</button>
            </form>
        </div>
    </div>

    <!-- ===== MODAL CONJUNTO COM UPLOAD DE IMAGEM ===== -->
    <div class="modal-overlay" id="modal-conjunto" style="z-index: 1050;">
        <div class="modal-content">
            <div class="modal-header">
                <h3 id="titulo_modal_conjunto">Cadastrar Subconjunto</h3>
                <button class="btn-close" onclick="fecharModal('modal-conjunto')">&times;</button>
            </div>
            <form id="form-conjunto" onsubmit="salvarDados(event, 'conjuntos', 'form-conjunto')">
                <input type="hidden" name="id" id="id_conjunto_form">
                <input type="hidden" name="id_maquina" id="input_conjunto_maquina">

                <div class="form-group"><label>Código Conjunto</label><input type="text" name="codigo_conjunto"
                        required></div>
                <div class="form-group"><label>Nome / Descrição</label><input type="text" name="descricao" required>
                </div>
                <div class="form-group"><label>Repetições na Máquina</label><input type="number" name="quantidade"
                        id="input_qtd_conjunto" value="1" min="1" required></div>

                <div class="form-group">
                    <label>Imagem do Subconjunto (Upload Opcional)</label>
                    <input type="file" id="file_imagem_upload" accept="image/*" onchange="processarUploadImagem(this)"
                        style="background: none; padding: 0; border: none;">
                    <input type="hidden" name="imagem" id="input_imagem_base64">

                    <div id="preview_imagem_container" style="margin-top: 10px; display: none;">
                        <img id="preview_imagem_img" src=""
                            style="height: 60px; border-radius: 6px; border: 1px solid var(--border); object-fit: cover;">
                        <button type="button" class="btn btn-sm btn-danger"
                            style="margin-left: 10px; vertical-align: bottom;" onclick="removerImagemPreview()">Remover
                            Foto</button>
                    </div>
                </div>

                <button type="submit" class="btn btn-primary" style="width:100%;">Salvar Subconjunto</button>
            </form>
        </div>
    </div>

    <div class="modal-overlay" id="modal-solda" style="z-index: 1050;">
        <div class="modal-content">
            <div class="modal-header">
                <h3 id="titulo_modal_solda">Apontamento de Cordão</h3>
                <button class="btn-close" onclick="fecharModal('modal-solda')">&times;</button>
            </div>
            <form id="form-solda" onsubmit="salvarDados(event, 'soldas', 'form-solda')">
                <input type="hidden" name="id" id="id_solda_form">
                <input type="hidden" name="id_conjunto" id="input_solda_conjunto">

                <div class="form-group">
                    <label>Parâmetro Aplicado</label>
                    <select name="id_parametro" id="select_parametro_solda" required>
                        <option value="">Selecione a configuração padrão...</option>
                        <?php foreach ($parametros as $param): ?>
                            <option value="<?= $param['id'] ?>"><?= htmlspecialchars($param['nome_configuracao']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="form-group"><label>Identificação da Junta</label><input type="text" name="identificacao"
                        id="input_identificacao_solda" required></div>
                <div class="form-row">
                    <div class="form-group"><label>Perna Z (mm)</label><input type="number" step="0.1" name="perna_mm"
                            id="input_perna_solda" required></div>
                    <div class="form-group"><label>Comp. L (mm)</label><input type="number" step="0.1"
                            name="comprimento_mm" id="input_comp_solda" required></div>
                    <div class="form-group"><label>Repetições</label><input type="number" name="quantidade"
                            id="input_qtd_solda" value="1" min="1" required></div>
                </div>
                <button type="submit" class="btn btn-primary" style="width:100%;">Salvar Cordão</button>
            </form>
        </div>
    </div>

    <!-- ============================================== -->
    <!-- SCRIPT JS COMPLETAMENTE LIMPO E REVISADO       -->
    <!-- ============================================== -->
    <script>
        // === ESTADO GLOBAL DA TELA ===
        const parametrosBaseCadastrados = <?= json_encode($parametros) ?>;
        let openedMachine = null;
        let openedConjunto = null;
        let currentMaquinaData = null;

        // FECHAR MODAL AO CLICAR NO FUNDO ESCURO
        window.addEventListener('click', function (event) {
            if (event.target.classList.contains('modal-overlay')) {
                fecharModal(event.target.id);
            }
        });

        document.addEventListener('DOMContentLoaded', () => {
            const idAberta = sessionStorage.getItem('maquinaAberta');
            if (idAberta) abrirDashboard(idAberta);
        });

        // === PROCESSAMENTO DA IMAGEM ===
        function processarUploadImagem(input) {
            if (input.files && input.files[0]) {
                const file = input.files[0];
                const reader = new FileReader();
                reader.onload = function (e) {
                    const img = new Image();
                    img.onload = function () {
                        const canvas = document.createElement('canvas');
                        const MAX_WIDTH = 400;
                        let scaleSize = 1;
                        if (img.width > MAX_WIDTH) scaleSize = MAX_WIDTH / img.width;

                        canvas.width = img.width * scaleSize;
                        canvas.height = img.height * scaleSize;
                        const ctx = canvas.getContext('2d');
                        ctx.drawImage(img, 0, 0, canvas.width, canvas.height);

                        const base64Reduzida = canvas.toDataURL('image/jpeg', 0.8);

                        document.getElementById('input_imagem_base64').value = base64Reduzida;
                        document.getElementById('preview_imagem_img').src = base64Reduzida;
                        document.getElementById('preview_imagem_container').style.display = 'block';
                    }
                    img.src = e.target.result;
                };
                reader.readAsDataURL(file);
            }
        }

        function removerImagemPreview() {
            document.getElementById('file_imagem_upload').value = '';
            document.getElementById('input_imagem_base64').value = '';
            document.getElementById('preview_imagem_container').style.display = 'none';
            document.getElementById('preview_imagem_img').src = '';
        }

        // === COMUNICAÇÃO COM A API ===
        function formToJSON(formId) {
            const formData = new FormData(document.getElementById(formId));
            const obj = {};
            formData.forEach((value, key) => obj[key] = value);
            return obj;
        }

        async function salvarDados(event, endpoint, formId) {
            event.preventDefault();
            const data = formToJSON(formId);
            const method = data.id ? 'PUT' : 'POST';
            const url = data.id ? `api.php?route=${endpoint}/${data.id}` : `api.php?route=${endpoint}`;

            try {
                const response = await fetch(url, {
                    method: method,
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify(data)
                });
                const result = await response.json();

                if (result.status === 'sucesso') {
                    const modal = document.getElementById(formId).closest('.modal-overlay');
                    if (modal) fecharModal(modal.id);

                    if ((endpoint === 'conjuntos' || endpoint === 'soldas') && openedMachine) {
                        await refreshDashboardDados();
                    } else {
                        location.reload();
                    }
                } else alert('Erro: ' + result.mensagem);
            } catch (error) {
                alert('Falha na comunicação com o servidor.');
            }
        }

        async function deletarRegistro(endpoint, id) {
            if (!confirm('Tem certeza que deseja excluir permanentemente este registro?')) return;
            try {
                const response = await fetch(`api.php?route=${endpoint}/${id}`, { method: 'DELETE' });
                const result = await response.json();
                if (result.status === 'sucesso') {
                    if ((endpoint === 'conjuntos' || endpoint === 'soldas') && openedMachine) {
                        if (endpoint === 'conjuntos') fecharModal('modal-detalhes-conjunto');
                        await refreshDashboardDados();
                    } else {
                        location.reload();
                    }
                } else alert('Erro: ' + result.mensagem);
            } catch (error) {
                alert('Falha ao excluir.');
            }
        }

        async function duplicarConjunto(id_conjunto) {
            if (!confirm('Copiar este subconjunto e TODAS as soldas atreladas a ele?')) return;
            try {
                const response = await fetch(`api.php?route=conjuntos/duplicar/${id_conjunto}`, { method: 'POST' });
                const result = await response.json();
                if (result.status === 'sucesso') await refreshDashboardDados();
                else alert('Erro: ' + result.mensagem);
            } catch (error) {
                alert('Falha ao duplicar.');
            }
        }

        // === FUNÇÕES GERAIS DE UI ===
        function filtrarMaquinas() {
            const input = document.getElementById('inputBusca').value.toUpperCase();
            document.querySelectorAll('#tabelaMaquinas .master-row').forEach(tr => {
                tr.style.display = (tr.innerText.toUpperCase().indexOf(input) > -1) ? '' : 'none';
            });
        }

        function abrirModal(id) { document.getElementById(id).style.display = 'flex'; }

        function fecharModal(id) {
            document.getElementById(id).style.display = 'none';
            if (id === 'modal-dashboard') {
                openedMachine = null;
                sessionStorage.removeItem('maquinaAberta');
            }
        }

        // Preparação de Modais de Cadastro
        function prepararNovaMaquina() {
            document.getElementById('form-maquina').reset();
            document.getElementById('id_maquina_form').value = '';
            document.getElementById('titulo_modal_maquina').innerText = 'Novo Equipamento';
            abrirModal('modal-maquina');
        }

        function prepararEdicaoMaquina(id, codigo, descricao) {
            document.getElementById('form-maquina').reset();
            document.getElementById('id_maquina_form').value = id;
            document.getElementById('input_cod_maq').value = codigo;
            document.getElementById('input_desc_maq').value = descricao;
            document.getElementById('titulo_modal_maquina').innerText = 'Editar Equipamento';
            abrirModal('modal-maquina');
        }

        function prepararNovoParametro() {
            document.getElementById('form-parametro').reset();
            document.getElementById('id_param_form').value = '';
            document.getElementById('titulo_modal_param').innerText = 'Nova Configuração Base';
            fecharModal('modal-lista-parametros');
            abrirModal('modal-form-parametro');
        }

        function prepararEdicaoParametro(param) {
            const form = document.getElementById('form-parametro');
            form.reset();
            for (const [key, value] of Object.entries(param)) {
                const input = form.elements[key];
                if (input) input.value = value;
            }
            document.getElementById('titulo_modal_param').innerText = 'Editar Configuração';
            fecharModal('modal-lista-parametros');
            abrirModal('modal-form-parametro');
        }

        function prepararModalConjunto(id_maquina) {
            document.getElementById('form-conjunto').reset();
            document.getElementById('id_conjunto_form').value = '';
            document.getElementById('input_conjunto_maquina').value = id_maquina;
            if (document.getElementById('input_qtd_conjunto')) document.getElementById('input_qtd_conjunto').value = '1';
            document.getElementById('titulo_modal_conjunto').innerText = 'Cadastrar Subconjunto';
            removerImagemPreview();
            abrirModal('modal-conjunto');
        }

        function prepararEdicaoConjunto(id, id_maquina, codigo, descricao, imagem, quantidade) {
            document.getElementById('form-conjunto').reset();
            document.getElementById('id_conjunto_form').value = id;
            document.getElementById('input_conjunto_maquina').value = id_maquina;
            document.getElementById('form-conjunto').elements['codigo_conjunto'].value = codigo;
            document.getElementById('form-conjunto').elements['descricao'].value = descricao;
            if (document.getElementById('input_qtd_conjunto')) document.getElementById('input_qtd_conjunto').value = quantidade || 1;

            if (imagem && imagem.trim() !== '') {
                document.getElementById('input_imagem_base64').value = imagem;
                document.getElementById('preview_imagem_img').src = imagem;
                document.getElementById('preview_imagem_container').style.display = 'block';
            } else {
                removerImagemPreview();
            }
            document.getElementById('titulo_modal_conjunto').innerText = 'Editar Subconjunto';
            abrirModal('modal-conjunto');
        }

        function prepararModalSolda(id_conjunto) {
            document.getElementById('form-solda').reset();
            document.getElementById('id_solda_form').value = '';
            document.getElementById('input_solda_conjunto').value = id_conjunto;
            document.getElementById('titulo_modal_solda').innerText = 'Novo Apontamento de Cordão';
            abrirModal('modal-solda');
        }

        function prepararEdicaoSolda(solda) {
            document.getElementById('form-solda').reset();
            document.getElementById('id_solda_form').value = solda.id;
            document.getElementById('input_solda_conjunto').value = solda.id_conjunto;

            document.getElementById('select_parametro_solda').value = solda.id_parametro;
            document.getElementById('input_identificacao_solda').value = solda.identificacao;
            document.getElementById('input_perna_solda').value = solda.perna_mm;
            document.getElementById('input_comp_solda').value = solda.comprimento_mm;
            document.getElementById('input_qtd_solda').value = solda.quantidade;

            document.getElementById('titulo_modal_solda').innerText = 'Editar Cordão de Solda';
            abrirModal('modal-solda');
        }

        // === CONTROLE DO DASHBOARD E RENDERIZAÇÃO ===
        async function abrirDashboard(id_maquina) {
            openedMachine = id_maquina;
            sessionStorage.setItem('maquinaAberta', id_maquina);
            document.getElementById('dash_title').innerHTML = 'Carregando estrutura...';
            document.getElementById('dash_top_content').innerHTML = '';
            document.getElementById('dash_list_content').innerHTML = '<div style="text-align:center; padding: 40px; color: var(--text-muted);">Processando cálculos de engenharia...</div>';
            abrirModal('modal-dashboard');
            await refreshDashboardDados();
        }

        async function refreshDashboardDados() {
            if (!openedMachine) return;
            try {
                const response = await fetch(`api.php?route=arvore/${openedMachine}`);
                currentMaquinaData = await response.json();

                if (currentMaquinaData.erro) {
                    document.getElementById('dash_list_content').innerHTML = `<div style="color:var(--danger); font-weight:bold;">${currentMaquinaData.erro}</div>`;
                    return;
                }

                renderDashboardModal();

                if (openedConjunto && document.getElementById('modal-detalhes-conjunto').style.display === 'flex') {
                    abrirDetalhesConjunto(openedConjunto);
                }

                if (openedConjunto && document.getElementById('modal-lista-soldas').style.display === 'flex') {
                    renderSoldasModal(openedConjunto);
                }
            } catch (error) {
                document.getElementById('dash_list_content').innerHTML = `<div style="color:var(--danger);">Falha de comunicação com o servidor.</div>`;
            }
        }

        function renderDashboardModal() {
            const maq = currentMaquinaData;

            let linearMM_global = 0, tempoMin_global = 0, arameKg_global = 0, gasL_global = 0, custoArame_global = 0, custoGas_global = 0;
            let mapaZ = {};

            maq.conjuntos.forEach(conj => {
                let qtd_conjunto = parseInt(conj.quantidade) || 1;

                conj.soldas.forEach(solda => {
                    const z = parseFloat(solda.perna_mm) || 0;
                    const chave = z.toFixed(2);
                    const r = solda.resultados_calculados;
                    const vs = (parseFloat(r.velocidade_soldagem_cm_min) || 0) * 10;

                    const comp_global = (parseFloat(r.comprimento_efetivo_mm) || 0) * qtd_conjunto;
                    linearMM_global += comp_global;
                    tempoMin_global += (parseFloat(r.tempo_arco_minutos) || 0) * qtd_conjunto;
                    arameKg_global += (parseFloat(r.massa_arame_kg) || 0) * qtd_conjunto;
                    gasL_global += (parseFloat(r.consumo_gas_litros) || 0) * qtd_conjunto;
                    custoArame_global += (parseFloat(r.custo_arame_brl) || 0) * qtd_conjunto;
                    custoGas_global += (parseFloat(r.custo_gas_brl) || 0) * qtd_conjunto;

                    if (!mapaZ[chave]) {
                        mapaZ[chave] = { z: z, vs: vs, compTotal: 0 };
                    }
                    mapaZ[chave].compTotal += comp_global;
                });
            });

            document.getElementById('dash_title').innerHTML = `<span style="color:var(--primary); font-weight: 800;">${maq.codigo_maquina}</span> &nbsp;|&nbsp; ${maq.descricao}`;

            const linearMetros = linearMM_global / 1000;
            const textoHorasTotais = tempoMin_global >= 60 ? `≈ ${Math.floor(tempoMin_global / 60)}h ${Math.round(tempoMin_global % 60)}m` : '';
            const custoTotal = custoArame_global + custoGas_global;

            const listaZ = Object.values(mapaZ).sort((a, b) => b.z - a.z);
            const buscaAtual = document.getElementById('input_busca_conjunto')?.value || '';
            const ordemAtual = document.getElementById('select_ordem_conjunto')?.value || 'codigo_asc';

            maq.totais_maquina.comprimento_linear_total_mm = linearMM_global;
            maq.totais_maquina.tempo_total_arco_minutos = tempoMin_global;
            maq.totais_maquina.consumo_total_arame_kg = arameKg_global;
            maq.totais_maquina.consumo_total_gas_litros = gasL_global;
            maq.totais_maquina.custo_total_arame_brl = custoArame_global;
            maq.totais_maquina.custo_total_gas_brl = custoGas_global;

            let htmlTop = `
            <style>
                .card-interactive { transition: all 0.2s ease; cursor: pointer; position: relative; }
                .card-interactive:hover { transform: translateY(-3px); box-shadow: 0 8px 15px -3px rgba(0,0,0,0.1); border-color: var(--primary); }
                .financeiro.card-interactive:hover { border-color: var(--success); }
                .click-hint { position: absolute; top: 8px; right: 10px; font-size: 1em; opacity: 0; transition: opacity 0.2s; filter: grayscale(1); }
                .card-interactive:hover .click-hint { opacity: 0.5; }
                .modern-badge { font-size: 0.75em; text-transform: uppercase; font-weight: 800; padding: 3px 8px; border-radius: 6px; text-align: center; white-space: nowrap; }
                .badge-gray { background: #f1f5f9; color: #475569; border: 1px solid #e2e8f0; }
                .badge-green { background: #dcfce7; color: #15803d; border: 1px solid #bbf7d0; }
                .data-row-container { display: flex; align-items: center; gap: 15px; font-size: 0.85em; padding: 6px 12px; border-radius: 8px; transition: 0.2s; }
                .row-unit { background: #f8fafc; border: 1px solid #e2e8f0; color: #64748b; }
                .row-total { background: #f0fdf4; border: 1px solid #bbf7d0; color: #0f172a; }
                .val-box { width: 85px; display: flex; flex-direction: column; }
                .val-label { font-size: 0.7em; text-transform: uppercase; font-weight: 600; opacity: 0.7; margin-bottom: 2px; }
            </style>
            
            <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom: 12px;">
                <h3 style="margin:0; color:var(--text-main); font-size: 1.1em;">Visão Geral do Equipamento</h3>
                <div style="display: flex; gap: 10px;">
                    <button class="btn btn-outline btn-sm" style="background:#fff; border-color:var(--border);" onclick="gerarRelatorioSelecionados()">📊 Relatório Analítico</button>
                    <button class="btn btn-success btn-sm" onclick="prepararModalConjunto(${maq.id})">+ Novo Subconjunto</button>
                </div>
            </div>
            
            <div style="display: grid; grid-template-columns: repeat(4, 1fr); gap: 12px; margin-bottom: 15px;">
                <div class="card card-interactive" style="padding: 12px 15px;" onclick="mostrarInfoCard('linear')">
                    <span class="click-hint">🔍</span>
                    <div class="card-title" style="margin-bottom: 4px; font-size: 0.7em;">Comp. Linear</div>
                    <div class="card-value" style="font-size: 1.4em;">
                        ${linearMM_global.toLocaleString('pt-BR', { minimumFractionDigits: 2 })} <span style="font-size:0.5em; color:var(--text-muted); margin-left: 3px;">mm</span>
                    </div>
                    <div style="display: flex; justify-content: space-between; font-size: 0.8em; color: var(--text-muted); margin-top: 6px; font-weight: 600;">
                        <span>📏 ${linearMetros.toLocaleString('pt-BR', { minimumFractionDigits: 2 })} m</span>
                        <span style="color: var(--primary); font-weight: normal;">Detalhes ⭷</span>
                    </div>
                </div>
                <div class="card card-interactive" style="padding: 12px 15px;" onclick="mostrarInfoCard('tempo')">
                    <span class="click-hint">🔍</span>
                    <div class="card-title" style="margin-bottom: 4px; font-size: 0.7em;">Tempo Arco Aberto</div>
                    <div class="card-value" style="font-size: 1.4em;">
                        ${tempoMin_global.toLocaleString('pt-BR', { minimumFractionDigits: 2 })} <span style="font-size:0.5em; color:var(--text-muted); margin-left: 3px;">min</span>
                    </div>
                    <div style="display: flex; justify-content: space-between; font-size: 0.8em; color: var(--text-muted); margin-top: 6px; font-weight: 600;">
                        <span>⏱️ ${textoHorasTotais}</span>
                        <span style="color: var(--primary); font-weight: normal;">Detalhes ⭷</span>
                    </div>
                </div>
                <div class="card card-interactive" style="padding: 12px 15px;" onclick="mostrarInfoCard('arame')">
                    <span class="click-hint">🔍</span>
                    <div class="card-title" style="margin-bottom: 4px; font-size: 0.7em;">Consumo de Arame</div>
                    <div class="card-value" style="font-size: 1.4em;">
                        ${arameKg_global.toLocaleString('pt-BR', { minimumFractionDigits: 3 })} <span style="font-size:0.5em; color:var(--text-muted); margin-left: 3px;">kg</span>
                    </div>
                    <div style="display: flex; justify-content: space-between; font-size: 0.8em; color: var(--text-muted); margin-top: 6px; font-weight: 600;">
                        <span style="color: #b45309; background: #fef3c7; padding: 1px 4px; border-radius: 4px;">📦 ≈ ${(arameKg_global / 15).toLocaleString('pt-BR', { minimumFractionDigits: 1 })} rolos</span>
                        <span style="color: var(--primary); font-weight: normal;">Detalhes ⭷</span>
                    </div>
                </div>
                <div class="card financeiro card-interactive" style="padding: 12px 15px;" onclick="mostrarInfoCard('financeiro')">
                    <span class="click-hint">🔍</span>
                    <div class="card-title" style="margin-bottom: 4px; font-size: 0.7em;">Custo Consumíveis Totais</div>
                    <div class="card-value" style="font-size: 1.4em;">R$ ${custoTotal.toLocaleString('pt-BR', { minimumFractionDigits: 2 })}</div>
                    <div style="display: flex; justify-content: space-between; font-size: 0.75em; margin-top: 6px; font-weight: 600; border-top: 1px solid #bbf7d0; padding-top: 6px;">
                        <span style="color: #15803d;">🧵 R$ ${custoArame_global.toLocaleString('pt-BR', { minimumFractionDigits: 2 })}</span>
                        <span style="color: #15803d;">💨 R$ ${custoGas_global.toLocaleString('pt-BR', { minimumFractionDigits: 2 })}</span>
                    </div>
                </div>
            </div>
            `;

            if (listaZ.length > 0) {
                htmlTop += `
            <div style="background: #ffffff; border: 1px solid var(--border); border-radius: 8px; padding: 10px 15px; margin-bottom: 15px; box-shadow: 0 1px 2px rgba(0,0,0,0.02);">
                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 10px;">
                    <div style="font-weight: 700; color: var(--text-main); font-size: 0.85em; display: flex; align-items: center; gap: 6px;">
                        <span style="color: var(--primary);">⚡</span> 
                        <span>Cordões Aplicados</span>
                        <span style="font-size: 0.8em; color: var(--text-muted); font-weight: normal;">(Z vs VS)</span>
                    </div>
                    <div style="font-size: 0.75em; color: var(--text-muted); background: #f1f5f9; padding: 2px 8px; border-radius: 10px; font-weight: 600;">
                        ${listaZ.length} tipo(s) no projeto
                    </div>
                </div>
                <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(260px, 1fr)); gap: 10px;">
            `;

                listaZ.forEach(item => {
                    const totalLinearParaPorcentagem = linearMM_global > 0 ? linearMM_global : 1;
                    const percLinear = ((item.compTotal / totalLinearParaPorcentagem) * 100).toFixed(1);

                    htmlTop += `
                    <div style="background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 6px; padding: 8px 12px; border-left: 3px solid var(--primary); display: flex; justify-content: space-between; align-items: center; gap: 10px;">
                        <div style="display: flex; gap: 12px; align-items: center;">
                            <div>
                                <span style="font-size: 0.65em; color: var(--text-muted); text-transform: uppercase; font-weight: 600; display: block; margin-bottom: 2px;">Z (mm)</span>
                                <strong style="color: var(--primary); font-size: 1.15em;">${item.z.toLocaleString('pt-BR', { minimumFractionDigits: 1 })}</strong>
                            </div>
                            <div style="border-left: 1px solid #cbd5e1; padding-left: 12px;">
                                <span style="font-size: 0.65em; color: var(--text-muted); text-transform: uppercase; font-weight: 600; display: block; margin-bottom: 2px;">VS (mm/min)</span>
                                <span style="background: #fef3c7; color: #b45309; padding: 1px 4px; border-radius: 4px; font-weight: 800; font-size: 1.05em; display: inline-block;">
                                    ${item.vs.toLocaleString('pt-BR', { maximumFractionDigits: 0 })}
                                </span>
                            </div>
                        </div>
                        <div style="text-align: right; font-size: 0.75em; color: var(--text-muted);">
                            <div style="margin-bottom: 3px;"><strong style="color: var(--text-main);">${(item.compTotal / 1000).toLocaleString('pt-BR', { minimumFractionDigits: 2 })} m</strong> aplicados</div>
                            <span style="font-weight: 700; color: var(--text-main); background: #e2e8f0; padding: 1px 5px; border-radius: 4px;">${percLinear}%</span>
                        </div>
                    </div>
                `;
                });
                htmlTop += `</div></div>`;
            }

            htmlTop += `
            <div style="display: flex; gap: 10px; align-items: center; background: #f1f5f9; padding: 8px 15px; border-radius: 6px; border: 1px solid var(--border);">
                <div style="flex: 1; position: relative;">
                    <span style="position: absolute; left: 10px; top: 7px; color: var(--text-muted); font-size: 1em;">🔍</span>
                    <input type="text" id="input_busca_conjunto" placeholder="Pesquisar subconjunto..." 
                           style="width: 100%; padding: 7px 10px 7px 35px; border: 1px solid #cbd5e1; border-radius: 4px; box-sizing: border-box; font-size: 0.9em;" 
                           oninput="renderListaConjuntos()">
                </div>
                <div style="display: flex; align-items: center; gap: 8px;">
                    <label style="font-size: 0.8em; color: var(--text-muted); font-weight: 600; white-space: nowrap;">Ordenar:</label>
                    <select id="select_ordem_conjunto" style="padding: 6px 10px; border: 1px solid #cbd5e1; border-radius: 4px; font-size: 0.85em; background: #fff;" onchange="renderListaConjuntos()">
                        <option value="codigo_asc">Código (A - Z)</option>
                        <option value="codigo_desc">Código (Z - A)</option>
                        <option value="custo_desc">Maior Custo ($)</option>
                        <option value="massa_desc">Maior Massa (kg)</option>
                        <option value="tempo_desc">Maior Tempo (min)</option>
                    </select>
                </div>
            </div>
            `;

            document.getElementById('dash_top_content').innerHTML = htmlTop;

            if (document.getElementById('input_busca_conjunto')) document.getElementById('input_busca_conjunto').value = buscaAtual;
            if (document.getElementById('select_ordem_conjunto')) document.getElementById('select_ordem_conjunto').value = ordemAtual;

            renderListaConjuntos();
        }

        function renderListaConjuntos() {
            const maq = currentMaquinaData;
            const termoBusca = (document.getElementById('input_busca_conjunto')?.value || '').toLowerCase();
            const ordem = document.getElementById('select_ordem_conjunto')?.value || 'codigo_asc';

            let conjuntosFiltrados = maq.conjuntos.map(conj => {
                let uCusto = 0, uArame = 0, uTempo = 0, uLinear = 0;
                let qtd = parseInt(conj.quantidade) || 1;

                conj.soldas.forEach(s => {
                    const r = s.resultados_calculados;
                    uCusto += (r.custo_arame_brl + r.custo_gas_brl);
                    uArame += r.massa_arame_kg;
                    uTempo += r.tempo_arco_minutos;
                    uLinear += r.comprimento_efetivo_mm;
                });

                return {
                    ...conj,
                    qtd_conjunto: qtd,
                    unit_custo: uCusto,
                    unit_arame: uArame,
                    unit_tempo: uTempo,
                    unit_linear: uLinear,
                    temp_custo: uCusto * qtd,
                    temp_arame: uArame * qtd,
                    temp_tempo: uTempo * qtd,
                    temp_linear: uLinear * qtd
                };
            });

            if (termoBusca) {
                conjuntosFiltrados = conjuntosFiltrados.filter(c =>
                    c.codigo_conjunto.toLowerCase().includes(termoBusca) || c.descricao.toLowerCase().includes(termoBusca)
                );
            }

            conjuntosFiltrados.sort((a, b) => {
                if (ordem === 'codigo_asc') return a.codigo_conjunto.localeCompare(b.codigo_conjunto);
                if (ordem === 'codigo_desc') return b.codigo_conjunto.localeCompare(a.codigo_conjunto);
                if (ordem === 'custo_desc') return b.temp_custo - a.temp_custo;
                if (ordem === 'massa_desc') return b.temp_arame - a.temp_arame;
                if (ordem === 'tempo_desc') return b.temp_tempo - a.temp_tempo;
                return 0;
            });

            let htmlList = `
            <div style="padding: 10px 5px; color: var(--text-muted); font-size: 0.9em; font-weight: 500; display:flex; align-items:center; gap:10px;">
                <input type="checkbox" style="width: 16px; height: 16px; cursor: pointer;" onchange="toggleSelecionarTodos(this)"> Selecionar Todos os ${conjuntosFiltrados.length} resultados
            </div>
            `;

            if (conjuntosFiltrados.length === 0) {
                htmlList += `<div style="border: 1px dashed var(--border); padding: 40px; text-align: center; border-radius: 8px; color: var(--text-muted);">Nenhum subconjunto atende aos critérios de pesquisa.</div>`;
            } else {
                conjuntosFiltrados.forEach(conj => {
                    const imgMiniatura = (conj.imagem && conj.imagem.trim() !== '') ?
                        `<img src="${conj.imagem}" style="width: 65px; height: 65px; object-fit: contain; border-radius: 8px; border: 1px solid #cbd5e1; background: #fff; flex-shrink: 0; padding: 2px;">` :
                        `<div style="width: 65px; height: 65px; display: flex; align-items: center; justify-content: center; background: #f1f5f9; border: 1px dashed #cbd5e1; border-radius: 8px; color: #94a3b8; font-size: 0.6em; text-align: center; flex-shrink: 0;">Sem<br>Foto</div>`;

                    htmlList += `
                    <div class="conjunto-box-clean" style="display: grid; grid-template-columns: minmax(250px, 1.2fr) auto auto; gap: 25px; align-items: center; padding: 18px 20px; border-bottom: 1px solid var(--border);" onclick="abrirDetalhesConjunto(${conj.id})">
                        
                        <!-- Identificação -->
                        <div style="display: flex; align-items: center; gap: 15px; overflow: hidden;">
                            <input type="checkbox" class="conjunto-checkbox" value="${conj.id}" style="width: 18px; height: 18px; cursor: pointer; flex-shrink: 0;" onclick="event.stopPropagation()">
                            ${imgMiniatura}
                            <div style="line-height: 1.4; overflow: hidden; display: flex; flex-direction: column; justify-content: center;">
                                <div><span class="badge-id" style="font-size: 0.75em; display: inline-block; margin-bottom: 4px; padding: 3px 8px;">${conj.codigo_conjunto}</span></div>
                                <strong style="font-size: 1.05em; color: var(--primary); white-space: nowrap; overflow: hidden; text-overflow: ellipsis; display: block; text-transform: uppercase;">${conj.descricao}</strong>
                            </div>
                        </div>
                        
                        <!-- Colunas Duplas de Informação (UX Melhorada com Cards Internos) -->
                        <div style="display: flex; flex-direction: column; gap: 6px;">
                            <!-- Unitário -->
                            <div class="data-row-container row-unit">
                                <span class="modern-badge badge-gray" style="width: 55px;">1 Peça</span>
                                <div class="val-box"><span class="val-label">Linear</span><strong>${parseFloat(conj.unit_linear / 1000).toLocaleString('pt-BR', { minimumFractionDigits: 3 })} m</strong></div>
                                <div class="val-box"><span class="val-label">Tempo</span><strong>${parseFloat(conj.unit_tempo).toLocaleString('pt-BR', { minimumFractionDigits: 1 })} min</strong></div>
                                <div class="val-box"><span class="val-label">Massa</span><strong>${parseFloat(conj.unit_arame).toLocaleString('pt-BR', { minimumFractionDigits: 3 })} kg</strong></div>
                                <div class="val-box" style="width: 95px;"><span class="val-label">Custo</span><strong style="color: #16a34a;">R$ ${parseFloat(conj.unit_custo).toLocaleString('pt-BR', { minimumFractionDigits: 2 })}</strong></div>
                            </div>
                            <!-- Total -->
                            <div class="data-row-container row-total">
                                <span class="modern-badge badge-green" style="width: 55px;">${conj.qtd_conjunto}X MÁQ</span>
                                <div class="val-box"><span class="val-label">Linear</span><strong>${parseFloat(conj.temp_linear / 1000).toLocaleString('pt-BR', { minimumFractionDigits: 3 })} m</strong></div>
                                <div class="val-box"><span class="val-label">Tempo</span><strong>${parseFloat(conj.temp_tempo).toLocaleString('pt-BR', { minimumFractionDigits: 1 })} min</strong></div>
                                <div class="val-box"><span class="val-label">Massa</span><strong>${parseFloat(conj.temp_arame).toLocaleString('pt-BR', { minimumFractionDigits: 3 })} kg</strong></div>
                                <div class="val-box" style="width: 95px;"><span class="val-label">Custo Total</span><strong style="color: #15803d; font-size: 1.1em;">R$ ${parseFloat(conj.temp_custo).toLocaleString('pt-BR', { minimumFractionDigits: 2 })}</strong></div>
                            </div>
                        </div>

                        <!-- Ações -->
                        <div style="display: flex; gap: 8px; align-items: center; flex-shrink: 0; padding-left: 15px; border-left: 1px solid #e2e8f0;" onclick="event.stopPropagation();">
                            <button class="btn btn-outline btn-sm" style="background:#fff; color:var(--text-main); display:flex; align-items:center; gap:5px;" onclick="abrirDetalhesConjunto(${conj.id})">👁️ Detalhes</button>
                            <button class="btn btn-warning btn-sm" onclick="prepararEdicaoConjunto(${conj.id}, ${maq.id}, '${conj.codigo_conjunto}', '${conj.descricao}', '${conj.imagem || ''}', ${conj.qtd_conjunto})">Editar</button>
                            <button class="btn btn-outline btn-sm" style="background:#fff;" onclick="duplicarConjunto(${conj.id})">Duplicar</button>
                            <button class="btn btn-danger btn-sm" onclick="deletarRegistro('conjuntos', ${conj.id})">Excluir</button>
                        </div>
                        
                    </div>`;
                });
            }
            document.getElementById('dash_list_content').innerHTML = htmlList;
        }

        // === TELA DE DETALHES INDIVIDUAL ===
        function abrirDetalhesConjunto(id_conjunto) {
            openedConjunto = id_conjunto;
            const conj = currentMaquinaData.conjuntos.find(c => c.id === id_conjunto);
            const qtd = parseInt(conj.quantidade) || 1;

            document.getElementById('detalhes_conjunto_title').innerHTML = `<span style="color:var(--text-muted); font-size:0.8em; font-weight:normal;">Detalhes de Engenharia:</span><br><span style="color:var(--primary);">${conj.codigo_conjunto}</span> - ${conj.descricao} <span class="badge-id" style="margin-left: 10px; background: #dcfce7; color: #15803d; border: 1px solid #bbf7d0;">${qtd}x na Máquina</span>`;

            if (conj.imagem && conj.imagem.trim() !== '') {
                document.getElementById('detalhes_img').src = conj.imagem;
                document.getElementById('detalhes_img').style.display = 'block';
                document.getElementById('detalhes_no_img').style.display = 'none';
            } else {
                document.getElementById('detalhes_img').style.display = 'none';
                document.getElementById('detalhes_no_img').style.display = 'flex';
            }

            let cCusto = 0, cArame = 0, cTempo = 0, cLinear = 0;

            conj.soldas.forEach(s => {
                const r = s.resultados_calculados;
                cCusto += (r.custo_arame_brl + r.custo_gas_brl);
                cArame += r.massa_arame_kg;
                cTempo += r.tempo_arco_minutos;
                cLinear += r.comprimento_efetivo_mm;
            });

            const textoHoras = cTempo >= 60 ? `<div style="font-size: 0.85em; color: var(--text-muted); margin-top: 5px;">≈ ${Math.floor(cTempo / 60)}h ${Math.round(cTempo % 60)}m</div>` : '';

            document.getElementById('detalhes_stats_container').innerHTML = `
                <div class="card" style="padding: 15px;">
                    <div class="card-title">Comp. Linear Unitário</div>
                    <div class="card-value">${parseFloat(cLinear).toLocaleString('pt-BR', { minimumFractionDigits: 2 })} <span style="font-size:0.5em; color:var(--text-muted);">mm</span></div>
                    <div style="font-size: 0.85em; color: var(--text-muted); margin-top: 5px;">${(cLinear / 1000).toLocaleString('pt-BR', { minimumFractionDigits: 2 })} m</div>
                </div>
                <div class="card" style="padding: 15px;">
                    <div class="card-title">Tempo Unitário</div>
                    <div class="card-value">${parseFloat(cTempo).toLocaleString('pt-BR', { minimumFractionDigits: 2 })} <span style="font-size:0.5em; color:var(--text-muted);">min</span></div>
                    ${textoHoras}
                </div>
                <div class="card" style="padding: 15px;">
                    <div class="card-title">Massa Unitária</div>
                    <div class="card-value">${parseFloat(cArame).toLocaleString('pt-BR', { minimumFractionDigits: 2 })} <span style="font-size:0.5em; color:var(--text-muted);">kg</span></div>
                </div>
                <div class="card financeiro" style="padding: 15px;">
                    <div class="card-title">Custo Unitário</div>
                    <div class="card-value" style="font-size:1.5em;">R$ ${parseFloat(cCusto).toLocaleString('pt-BR', { minimumFractionDigits: 2 })}</div>
                </div>
            `;

            document.getElementById('btn_detalhe_editar').onclick = function () {
                prepararEdicaoConjunto(conj.id, currentMaquinaData.id, conj.codigo_conjunto, conj.descricao, conj.imagem, conj.quantidade);
            };
            document.getElementById('btn_detalhe_cordoes').onclick = function () {
                abrirTelaSoldas(conj.id);
            };

            abrirModal('modal-detalhes-conjunto');
        }

        function abrirTelaSoldas(id_conjunto) {
            openedConjunto = id_conjunto;
            abrirModal('modal-lista-soldas');
            renderSoldasModal(id_conjunto);
        }

        function renderSoldasModal(id_conjunto) {
            const conj = currentMaquinaData.conjuntos.find(c => c.id === id_conjunto);
            document.getElementById('soldas_title').innerHTML = `<span style="color:var(--text-muted); font-size:0.85em; font-weight:normal;">Gerenciamento de Soldas:</span><br><span style="color:var(--primary);">${conj.codigo_conjunto}</span> - ${conj.descricao}`;

            let totalMassa = 0, totalComp = 0;
            conj.soldas.forEach(solda => {
                totalMassa += solda.resultados_calculados.massa_arame_kg;
                totalComp += (solda.comprimento_mm * solda.quantidade);
            });

            document.getElementById('soldas_top_fixed').innerHTML = `
                <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom: 10px; margin-top: 5px;">
                    <div style="font-size: 0.95em; color: var(--text-muted);">
                        Cordões cadastrados (Unitário): <strong style="color:var(--text-main);">${conj.soldas.length}</strong>
                    </div>
                    <button class="btn btn-primary" onclick="prepararModalSolda(${conj.id})">+ Novo Cordão</button>
                </div>
                <div style="background: #f8fafc; border: 1px solid var(--border); border-radius: 8px; display: flex; align-items: center; justify-content: space-between; padding: 10px 20px; box-shadow: inset 0 1px 2px rgba(0,0,0,0.02);">
                    <div style="font-weight: 600; color: var(--text-muted); text-transform: uppercase; font-size: 0.85em;">TOTAIS NESTE CONJUNTO (1 Peça):</div>
                    <div style="display: flex; gap: 30px; align-items: center;">
                        <div style="color: var(--text-main); font-weight: 700; font-size: 1.15em;">
                            ${parseFloat(totalComp).toLocaleString('pt-BR', { minimumFractionDigits: 2 })} <span style="font-size:0.75em; font-weight:normal; color:var(--text-muted);">mm</span>
                        </div>
                        <div style="color: var(--primary); font-weight: 700; font-size: 1.15em;">
                            ${parseFloat(totalMassa).toLocaleString('pt-BR', { minimumFractionDigits: 4 })} <span style="font-size:0.75em; font-weight:normal; color:var(--text-muted);">kg</span>
                        </div>
                    </div>
                </div>
            `;

            let htmlTable = `
                <div style="border: 1px solid var(--border); border-top: none; border-radius: 0 0 8px 8px; overflow: hidden;">
                <table class="table-interna" style="margin: 0; width: 100%; table-layout: fixed;">
                    <thead style="background: #ffffff; border-bottom: 2px solid var(--border);">
                        <tr>
                            <th style="width: 30%; text-align:left; padding-left: 20px; color: var(--text-muted);">Identificação da Junta</th>
                            <th style="width: 8%; text-align:center; color: var(--text-muted);">Z (mm)</th>
                            <th style="width: 13%; text-align:center; color: var(--text-muted);" title="Velocidade de Soldagem Estimada">VS (mm/min)</th>
                            <th style="width: 8%; text-align:center; color: var(--text-muted);">Passes</th>
                            <th style="width: 11%; text-align:center; color: var(--text-muted);">L (mm)</th>
                            <th style="width: 7%; text-align:center; color: var(--text-muted);">Qtd</th>
                            <th style="width: 12%; text-align:center; color: var(--text-muted);">Arame (kg)</th>
                            <th style="width: 11%; text-align:center; color: var(--text-muted);">Ações</th>
                        </tr>
                    </thead>
                    <tbody>`;

            if (conj.soldas.length === 0) {
                htmlTable += `<tr><td colspan="8" style="text-align:center; color:var(--text-muted); padding: 50px;">Nenhum cordão de solda cadastrado neste conjunto.</td></tr>`;
            } else {
                conj.soldas.forEach(solda => {
                    const r = solda.resultados_calculados;
                    const soldaJson = JSON.stringify({
                        id: solda.id, id_conjunto: solda.id_conjunto, id_parametro: solda.id_parametro,
                        identificacao: solda.identificacao, perna_mm: solda.perna_mm,
                        comprimento_mm: solda.comprimento_mm, quantidade: solda.quantidade
                    }).replace(/"/g, '&quot;');

                    const vsMmMin = (parseFloat(r.velocidade_soldagem_cm_min) || 0) * 10;

                    htmlTable += `
                        <tr style="background: #fff; border-bottom: 1px solid #f1f5f9;">
                            <td style="white-space: normal; word-wrap: break-word; line-height: 1.4; padding-left: 20px; padding-right: 15px;">
                                <strong style="color: var(--text-main); font-size: 0.85em; text-transform: uppercase;">${solda.identificacao}</strong>
                            </td>
                            <td style="text-align:center; font-weight:500; color:#475569;">${parseFloat(solda.perna_mm).toLocaleString('pt-BR', { minimumFractionDigits: 1 })}</td>
                            
                            <td style="text-align:center;">
                                <span style="background: #fef3c7; color: #b45309; padding: 4px 8px; border-radius: 4px; font-weight: 700; font-size: 0.9em; box-shadow: inset 0 0 0 1px #fde68a;">
                                    ${vsMmMin.toLocaleString('pt-BR', { maximumFractionDigits: 0 })}
                                </span>
                            </td>

                            <td style="text-align:center;"><span class="badge-id" style="background:#e0f2fe; color:#0369a1;">${r.numero_passes || 1}x</span></td>
                            <td style="text-align:center; font-weight:500; color:#475569;">${parseFloat(solda.comprimento_mm).toLocaleString('pt-BR', { minimumFractionDigits: 0 })}</td>
                            <td style="text-align:center; font-weight:700; color:var(--text-main);">${solda.quantidade}</td>
                            <td style="text-align:center; font-weight:700; color:var(--primary);">${parseFloat(r.massa_arame_kg).toLocaleString('pt-BR', { minimumFractionDigits: 3 })}</td>
                            <td style="text-align:center;">
                                <div style="display:flex; gap:6px; justify-content:center;">
                                    <button class="btn btn-warning btn-sm" style="padding: 4px 10px; border-radius: 4px;" title="Editar" onclick="prepararEdicaoSolda(${soldaJson})">✎</button>
                                    <button class="btn btn-danger btn-sm" style="padding: 4px 10px; border-radius: 4px;" title="Excluir" onclick="deletarRegistro('soldas', ${solda.id})">✖</button>
                                </div>
                            </td>
                        </tr>`;
                });
            }
            htmlTable += `</tbody></table></div>`;
            document.getElementById('soldas_content').innerHTML = htmlTable;
        }

        function mostrarInfoCard(tipo) {
            const t = currentMaquinaData.totais_maquina;
            let titulo = ''; let conteudo = '';

            const linearMM = parseFloat(t.comprimento_linear_total_mm);
            const linearM = linearMM / 1000;
            const tempoMin = parseFloat(t.tempo_total_arco_minutos);
            const horas = Math.floor(tempoMin / 60);
            const min = Math.round(tempoMin % 60);
            const gasL = parseFloat(t.consumo_total_gas_litros);
            const gasM3 = gasL / 1000;
            const arameKg = parseFloat(t.consumo_total_arame_kg);
            const rolos15 = (arameKg / 15);
            const tambores250 = (arameKg / 250);
            const custoArame = parseFloat(t.custo_total_arame_brl || 0);
            const custoGas = parseFloat(t.custo_total_gas_brl || 0);
            const custoTotal = custoArame + custoGas;

            const percArame = custoTotal > 0 ? ((custoArame / custoTotal) * 100).toFixed(1) : 0;
            const percGas = custoTotal > 0 ? ((custoGas / custoTotal) * 100).toFixed(1) : 0;

            if (tipo === 'linear') {
                titulo = '📏 Detalhamento: Comprimento Linear';
                conteudo = `
                    <div style="background: #f8fafc; padding: 15px; border-radius: 8px; border: 1px solid var(--border); margin-bottom: 15px;">
                        <div style="display: flex; justify-content: space-between; margin-bottom: 10px;">
                            <span style="color: var(--text-muted);">Total em Milímetros:</span>
                            <strong>${linearMM.toLocaleString('pt-BR', { minimumFractionDigits: 2 })} mm</strong>
                        </div>
                        <div style="display: flex; justify-content: space-between;">
                            <span style="color: var(--text-muted);">Total em Metros:</span>
                            <strong style="color: var(--primary); font-size: 1.2em;">${linearM.toLocaleString('pt-BR', { minimumFractionDigits: 2 })} m</strong>
                        </div>
                    </div>
                    <p style="font-size: 0.9em; color: var(--text-muted);">Soma global do comprimento multiplicando as repetições de todos os cordões e conjuntos na máquina.</p>
                `;
            } else if (tipo === 'tempo') {
                titulo = '⏱️ Detalhamento: Tempo e Gás';
                conteudo = `
                    <div style="background: #e0f2fe; padding: 15px; border-radius: 8px; border: 1px solid #bae6fd; margin-bottom: 15px;">
                        <div style="display: flex; justify-content: space-between; margin-bottom: 10px;">
                            <span style="color: #0369a1;">Arco Aberto (Minutos):</span>
                            <strong style="color: #0369a1;">${tempoMin.toLocaleString('pt-BR', { minimumFractionDigits: 2 })} min</strong>
                        </div>
                        <div style="display: flex; justify-content: space-between; margin-bottom: 15px; border-bottom: 1px solid #bae6fd; padding-bottom: 10px;">
                            <span style="color: #0369a1;">Arco Aberto (Horas):</span>
                            <strong style="color: #0369a1; font-size: 1.2em;">${horas}h ${min}m</strong>
                        </div>
                        <div style="display: flex; justify-content: space-between; margin-bottom: 10px;">
                            <span style="color: #0369a1;">Volume de Gás (Litros):</span>
                            <strong style="color: #0369a1;">${gasL.toLocaleString('pt-BR', { minimumFractionDigits: 2 })} L</strong>
                        </div>
                        <div style="display: flex; justify-content: space-between;">
                            <span style="color: #0369a1;">Volume de Gás (Cilindros/m³):</span>
                            <strong style="color: #0369a1; font-size: 1.2em;">${gasM3.toLocaleString('pt-BR', { minimumFractionDigits: 3 })} m³</strong>
                        </div>
                    </div>
                `;
            } else if (tipo === 'arame') {
                titulo = '📦 Detalhamento: Compras de Arame';
                conteudo = `
                    <div style="background: #fef3c7; padding: 15px; border-radius: 8px; border: 1px solid #fde68a; margin-bottom: 15px;">
                        <div style="display: flex; justify-content: space-between; margin-bottom: 15px; border-bottom: 1px solid #fde68a; padding-bottom: 10px;">
                            <span style="color: #b45309;">Massa Líquida Depositada:</span>
                            <strong style="color: #b45309; font-size: 1.2em;">${arameKg.toLocaleString('pt-BR', { minimumFractionDigits: 3 })} kg</strong>
                        </div>
                        <div style="display: flex; justify-content: space-between; margin-bottom: 10px;">
                            <span style="color: #b45309;">Rolos Standard (15 kg):</span>
                            <strong style="color: #b45309;">≈ ${rolos15.toLocaleString('pt-BR', { minimumFractionDigits: 1 })} rolos</strong>
                        </div>
                        <div style="display: flex; justify-content: space-between;">
                            <span style="color: #b45309;">Tambores (250 kg):</span>
                            <strong style="color: #b45309;">≈ ${tambores250.toLocaleString('pt-BR', { minimumFractionDigits: 2 })} tambores</strong>
                        </div>
                    </div>
                `;
            } else if (tipo === 'financeiro') {
                titulo = '💰 Detalhamento: Estrutura Financeira';
                conteudo = `
                    <div style="background: #f0fdf4; padding: 15px; border-radius: 8px; border: 1px solid #bbf7d0; margin-bottom: 15px;">
                        <div style="display: flex; justify-content: space-between; margin-bottom: 15px; border-bottom: 1px solid #bbf7d0; padding-bottom: 10px;">
                            <span style="color: #15803d; font-weight: 600;">CUSTO TOTAL:</span>
                            <strong style="color: #15803d; font-size: 1.3em;">R$ ${custoTotal.toLocaleString('pt-BR', { minimumFractionDigits: 2 })}</strong>
                        </div>
                        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 10px;">
                            <span style="color: #15803d;">🧵 Custo do Arame (${percArame}%):</span>
                            <strong style="color: #15803d;">R$ ${custoArame.toLocaleString('pt-BR', { minimumFractionDigits: 2 })}</strong>
                        </div>
                        <div style="display: flex; justify-content: space-between; align-items: center;">
                            <span style="color: #15803d;">💨 Custo do Gás (${percGas}%):</span>
                            <strong style="color: #15803d;">R$ ${custoGas.toLocaleString('pt-BR', { minimumFractionDigits: 2 })}</strong>
                        </div>
                    </div>
                `;
            }

            document.getElementById('info_card_title').innerHTML = titulo;
            document.getElementById('info_card_content').innerHTML = conteudo;
            abrirModal('modal-info-card');
        }

        function toggleSelecionarTodos(source) {
            const checkboxes = document.querySelectorAll('.conjunto-checkbox');
            checkboxes.forEach(cb => cb.checked = source.checked);
        }


        // ==============================================
        // RELATÓRIO PDF 100% AUTOAJUSTÁVEL E RESPONSIVO (ECRÃ + A4)
        // ==============================================
        function gerarRelatorioSelecionados() {
            const checkboxes = document.querySelectorAll('.conjunto-checkbox:checked');
            if (checkboxes.length === 0) {
                alert('Selecione pelo menos um conjunto na lista para gerar o relatório.');
                return;
            }

            let selecionados = [];
            let totalCusto = 0, totalCustoArame = 0, totalCustoGas = 0;
            let totalMassa = 0, totalGasL = 0, totalTempo = 0, totalLinear = 0;
            let totalPecasFisicas = 0, totalCordoesExecutados = 0;
            let mapaZ = {};

            const formatarHoras = (minutos) => {
                const horasDec = (minutos / 60).toLocaleString('pt-BR', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
                const h = Math.floor(minutos / 60);
                const m = Math.round(minutos % 60);
                return `${horasDec}h (${h}h ${m}m)`;
            };

            checkboxes.forEach(cb => {
                const idToFind = parseInt(cb.value);
                const conj = currentMaquinaData.conjuntos.find(c => c.id === idToFind);
                if (conj) {
                    selecionados.push(conj);
                    const qtd = parseInt(conj.quantidade) || 1;
                    totalPecasFisicas += qtd;

                    conj.soldas.forEach(s => {
                        const r = s.resultados_calculados;
                        const qtdSolda = parseInt(s.quantidade) || 1;
                        totalCordoesExecutados += (qtdSolda * qtd);

                        const cArame = (parseFloat(r.custo_arame_brl) || 0) * qtd;
                        const cGas = (parseFloat(r.custo_gas_brl) || 0) * qtd;
                        const massa = (parseFloat(r.massa_arame_kg) || 0) * qtd;
                        const gas = (parseFloat(r.consumo_gas_litros) || 0) * qtd;
                        const tempo = (parseFloat(r.tempo_arco_minutos) || 0) * qtd;
                        const comp = (parseFloat(r.comprimento_efetivo_mm) || 0) * qtd;

                        totalCustoArame += cArame;
                        totalCustoGas += cGas;
                        totalCusto += (cArame + cGas);
                        totalMassa += massa;
                        totalGasL += gas;
                        totalTempo += tempo;
                        totalLinear += comp;

                        const z = parseFloat(s.perna_mm) || 0;
                        const chave = z.toFixed(2);
                        const vs = (parseFloat(r.velocidade_soldagem_cm_min) || 0) * 10;
                        const passes = parseInt(r.numero_passes) || 1;

                        if (!mapaZ[chave]) {
                            mapaZ[chave] = { z: z, vs: vs, passes: passes, compTotal: 0, massaTotal: 0, tempoTotal: 0 };
                        }
                        mapaZ[chave].compTotal += comp;
                        mapaZ[chave].massaTotal += massa;
                        mapaZ[chave].tempoTotal += tempo;
                    });
                }
            });

            const linearMetros = totalLinear / 1000;
            const horasTotaisDecimal = totalTempo / 60;
            const horasInt = Math.floor(totalTempo / 60);
            const minRest = Math.round(totalTempo % 60);
            const textoHorasRelogio = `≈ ${horasInt}h ${minRest}m`;

            const totalRolos15kg = totalMassa / 15;
            const totalBarricas250kg = totalMassa / 250;
            const totalGasM3 = totalGasL / 1000;
            const totalCilindros10m3 = totalGasM3 / 10;

            const percArame = totalCusto > 0 ? ((totalCustoArame / totalCusto) * 100).toFixed(1) : 0;
            const percGas = totalCusto > 0 ? ((totalCustoGas / totalCusto) * 100).toFixed(1) : 0;

            const custoPorMetro = linearMetros > 0 ? (totalCusto / linearMetros) : 0;
            const custoPorHora = horasTotaisDecimal > 0 ? (totalCusto / horasTotaisDecimal) : 0;
            const taxaDeposicaoMediaKgH = horasTotaisDecimal > 0 ? (totalMassa / horasTotaisDecimal) : 0;

            const listaZ = Object.values(mapaZ).sort((a, b) => b.z - a.z);
            const dataAtual = new Date().toLocaleDateString('pt-BR', { day: '2-digit', month: '2-digit', year: 'numeric', hour: '2-digit', minute: '2-digit' });

            let html = `
                <style>
                    @page { size: A4 portrait; margin: 8mm; }
                    
                    .report-wrapper {
                        font-family: 'Inter', sans-serif;
                        color: #0f172a;
                        width: 100%;
                        max-width: 100%;
                        margin: 0 auto;
                        background: #fff;
                        padding: 10px;
                        box-sizing: border-box;
                    }
                    .report-wrapper * {
                        box-sizing: border-box;
                    }

                    /* Cabeçalho Autoajustável */
                    .report-header {
                        display: flex;
                        justify-content: space-between;
                        align-items: flex-start;
                        gap: 15px;
                        border-bottom: 3px solid var(--primary);
                        padding-bottom: 12px;
                        margin-bottom: 16px;
                    }
                    .report-header-left { flex: 1; min-width: 0; }
                    .report-header-right { text-align: right; font-size: 0.75em; color: #64748b; line-height: 1.4; flex-shrink: 0; }
                    
                    .section-title {
                        margin: 0 0 10px 0;
                        color: #1e293b;
                        font-size: 0.85em;
                        font-weight: 800;
                        text-transform: uppercase;
                        letter-spacing: 0.4px;
                        display: flex;
                        align-items: center;
                        gap: 6px;
                    }

                    /* Consolidação Global - 5 Colunas Elásticas que nunca cortam */
                    .report-summary-grid {
                        display: grid;
                        grid-template-columns: repeat(5, minmax(0, 1fr));
                        gap: 8px;
                        margin-bottom: 16px;
                        width: 100%;
                    }
                    .summary-card {
                        background: #f8fafc;
                        border: 1px solid #e2e8f0;
                        border-left: 3.5px solid var(--primary);
                        padding: 10px;
                        border-radius: 7px;
                        display: flex;
                        flex-direction: column;
                        justify-content: space-between;
                        min-width: 0;
                    }
                    .summary-card.amber { background: #fffbeb; border-color: #fde68a; border-left-color: #f59e0b; }
                    .summary-card.cyan { background: #f0f9ff; border-color: #bae6fd; border-left-color: #0284c7; }
                    .summary-card.success { background: #f0fdf4; border-color: #bbf7d0; border-left-color: #16a34a; }

                    .summary-label {
                        font-size: 0.62em;
                        text-transform: uppercase;
                        color: #64748b;
                        font-weight: 800;
                        margin-bottom: 4px;
                        line-height: 1.2;
                    }
                    .summary-val {
                        font-size: 1.12em;
                        font-weight: 800;
                        color: #0f172a;
                        line-height: 1.15;
                        word-break: keep-all;
                    }
                    .summary-val.success { color: #15803d; }

                    .summary-sub {
                        margin-top: 8px;
                        padding-top: 6px;
                        border-top: 1px dashed #cbd5e1;
                        display: flex;
                        flex-direction: column;
                        gap: 3px;
                        font-size: 0.68em;
                        color: #475569;
                    }
                    .summary-sub-line {
                        display: flex;
                        justify-content: space-between;
                        align-items: center;
                        gap: 4px;
                    }
                    .summary-sub-line strong { font-weight: 700; text-align: right; }

                    /* Cordões Aplicados (Z vs VS) - Autoajustável */
                    .z-report-box {
                        background: #ffffff;
                        border: 1px solid #e2e8f0;
                        border-radius: 8px;
                        padding: 10px 12px;
                        margin-bottom: 18px;
                        page-break-inside: avoid;
                    }
                    .z-report-grid {
                        display: grid;
                        grid-template-columns: repeat(4, minmax(0, 1fr));
                        gap: 8px;
                    }
                    .z-mini-card {
                        background: #f8fafc;
                        border: 1px solid #e2e8f0;
                        border-left: 3px solid var(--primary);
                        border-radius: 6px;
                        padding: 7px 9px;
                        display: flex;
                        flex-direction: column;
                        gap: 5px;
                        min-width: 0;
                    }
                    .z-mini-row {
                        display: flex;
                        justify-content: space-between;
                        align-items: center;
                        gap: 4px;
                    }

                    /* Listagem de Peças - Proporções Autoajustáveis */
                    .item-row {
                        display: grid;
                        grid-template-columns: 22px 54px minmax(0, 1.35fr) minmax(0, 1fr) minmax(0, 1fr);
                        gap: 10px;
                        align-items: stretch;
                        border: 1px solid #e2e8f0;
                        border-radius: 8px;
                        padding: 9px 10px;
                        margin-bottom: 8px;
                        background: #fff;
                        page-break-inside: avoid;
                        width: 100%;
                    }
                    .item-index { font-weight: 800; color: #94a3b8; text-align: right; padding-top: 3px; font-size: 0.8em; }
                    .item-img-box {
                        width: 54px;
                        height: 54px;
                        display: flex;
                        align-items: center;
                        justify-content: center;
                        border: 1px solid #cbd5e1;
                        border-radius: 6px;
                        background: #f8fafc;
                        overflow: hidden;
                    }
                    .item-img-box img { max-width: 100%; max-height: 100%; object-fit: contain; }
                    .item-info {
                        display: flex;
                        flex-direction: column;
                        justify-content: center;
                        border-right: 1px solid #e2e8f0;
                        padding-right: 8px;
                        min-width: 0;
                    }
                    .item-code { font-size: 0.72em; color: #64748b; font-weight: 700; margin-bottom: 2px; }
                    .item-desc {
                        font-weight: 800;
                        color: var(--primary);
                        font-size: 0.82em;
                        text-transform: uppercase;
                        line-height: 1.25;
                        word-wrap: break-word;
                    }
                    .item-badges { display: flex; flex-wrap: wrap; gap: 4px; margin-top: 5px; }
                    .badge-pill {
                        background: #f1f5f9;
                        border: 1px solid #e2e8f0;
                        color: #475569;
                        padding: 2px 5px;
                        border-radius: 4px;
                        font-size: 0.62em;
                        font-weight: 700;
                    }

                    /* Colunas Unitário e Total Máquina */
                    .data-col {
                        border-radius: 6px;
                        padding: 7px 9px;
                        display: flex;
                        flex-direction: column;
                        justify-content: space-between;
                        min-width: 0;
                    }
                    .data-col.unit { background: #f8fafc; border: 1px solid #e2e8f0; }
                    .data-col.total { background: #f0fdf4; border: 1px solid #bbf7d0; }
                    .data-col-title {
                        font-size: 0.64em;
                        text-transform: uppercase;
                        font-weight: 800;
                        margin-bottom: 4px;
                        padding-bottom: 3px;
                        display: block;
                    }
                    .data-col.unit .data-col-title { color: #64748b; border-bottom: 1px solid #cbd5e1; }
                    .data-col.total .data-col-title { color: var(--primary); border-bottom: 1px solid #86efac; }

                    .data-line {
                        display: flex;
                        justify-content: space-between;
                        align-items: baseline;
                        gap: 6px;
                        font-size: 0.7em;
                        margin-bottom: 2px;
                    }
                    .data-line span { color: #64748b; flex-shrink: 0; }
                    .data-line strong { color: #0f172a; font-weight: 700; text-align: right; }
                    .data-line.hours strong { color: #0369a1; font-weight: 800; }
                    .data-line.cost { margin-top: 3px; padding-top: 3px; border-top: 1px dashed #cbd5e1; }
                    .data-line.cost strong { font-size: 1.02em; font-weight: 800; }
                    .data-col.unit .data-line.cost strong { color: #16a34a; }
                    .data-col.total .data-line.cost strong { color: #15803d; }

                    /* Visão Geral Final */
                    .final-overview { margin-top: 22px; border-top: 3px solid var(--primary); padding-top: 14px; page-break-inside: avoid; }
                    .overview-grid { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 10px; margin-bottom: 14px; }
                    .ov-box { background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 8px; padding: 10px 12px; min-width: 0; }
                    .ov-box-title { font-size: 0.72em; font-weight: 800; text-transform: uppercase; color: var(--primary); border-bottom: 1px solid #cbd5e1; padding-bottom: 4px; margin-bottom: 6px; }
                    .ov-row { display: flex; justify-content: space-between; align-items: baseline; gap: 6px; font-size: 0.72em; padding: 3.5px 0; border-bottom: 1px dashed #e2e8f0; }
                    .ov-row:last-child { border-bottom: none; }
                    .ov-row span { color: #475569; }
                    .ov-row strong { color: #0f172a; text-align: right; }

                    .ov-table { width: 100%; border-collapse: collapse; font-size: 0.72em; margin-top: 8px; background: #fff; border: 1px solid #e2e8f0; border-radius: 6px; overflow: hidden; table-layout: auto; }
                    .ov-table th { background: #f1f5f9; color: #475569; text-transform: uppercase; font-weight: 800; padding: 6px 8px; text-align: right; border-bottom: 1px solid #cbd5e1; }
                    .ov-table th:first-child { text-align: left; }
                    .ov-table td { padding: 6px 8px; border-bottom: 1px solid #f1f5f9; color: #0f172a; text-align: right; }
                    .ov-table td:first-child { text-align: left; }

                    /* Ajuste Absoluto para Impressão A4 sem cortes laterais */
                    @media print {
                        body, html {
                            background: #fff !important;
                            margin: 0 !important;
                            padding: 0 !important;
                            width: 100% !important;
                        }
                        body > *:not(#modal-relatorio) { display: none !important; }
                        #modal-relatorio,
                        #modal-relatorio .modal-content,
                        #modal-relatorio .modal-body-scroll,
                        #print-area {
                            display: block !important;
                            position: static !important;
                            width: 100% !important;
                            max-width: 100% !important;
                            height: auto !important;
                            max-height: none !important;
                            box-shadow: none !important;
                            border: none !important;
                            margin: 0 !important;
                            padding: 0 !important;
                            overflow: visible !important;
                            background: transparent !important;
                        }
                        .no-print, .print-btn-container, .btn-close, #modal-relatorio .modal-header {
                            display: none !important;
                        }
                        .report-wrapper {
                            padding: 0 !important;
                            width: 100% !important;
                            max-width: 100% !important;
                        }
                    }
                </style>

                <div class="report-wrapper">
                    <!-- CABEÇALHO DO DOCUMENTO -->
                    <div class="report-header">
                        <div class="report-header-left">
                            <h1 style="color: var(--primary); margin: 0; font-size: 1.45em; font-weight: 800;">${currentMaquinaData.codigo_maquina}</h1>
                            <h2 style="margin: 3px 0 0 0; color: #475569; font-weight: 600; font-size: 0.95em; line-height: 1.3;">${currentMaquinaData.descricao}</h2>
                            <div style="margin-top: 5px; font-size: 0.78em; color: #64748b;">
                                Relatório Analítico Oficial &bull; <strong>${selecionados.length}</strong> subconjunto(s) único(s);
                            </div>
                        </div>
                        <div class="report-header-right">
                            Emitido em: <strong style="color: #0f172a;">${dataAtual}</strong><br>Sistema Agross | Engenharia
                            <div class="print-btn-container" style="margin-top: 8px;">
                                <button class="btn btn-primary" onclick="window.print()" style="padding: 6px 12px; font-size: 0.95em;">🖨️ Imprimir / Salvar PDF</button>
                            </div>
                        </div>
                    </div>

                    <!-- 1. CONSOLIDAÇÃO GLOBAL -->
                    <h3 class="section-title">📊 Consolidação Global de Engenharia e Suprimentos</h3>
                    <div class="report-summary-grid">
                        <div class="summary-card">
                            <div>
                                <div class="summary-label">Comp. Linear</div>
                                <div class="summary-val">${linearMetros.toLocaleString('pt-BR', { minimumFractionDigits: 2, maximumFractionDigits: 2 })} m</div>
                            </div>
                            <div class="summary-sub">
                                <div class="summary-sub-line"><span>Milímetros:</span> <strong>${totalLinear.toLocaleString('pt-BR', { minimumFractionDigits: 0, maximumFractionDigits: 0 })} mm</strong></div>
                                <div class="summary-sub-line"><span>Cordões:</span> <strong>${totalCordoesExecutados} un</strong></div>
                            </div>
                        </div>

                        <div class="summary-card">
                            <div>
                                <div class="summary-label">Tempo Arco Aberto</div>
                                <div class="summary-val">${totalTempo.toLocaleString('pt-BR', { minimumFractionDigits: 1, maximumFractionDigits: 1 })} min</div>
                            </div>
                            <div class="summary-sub">
                                <div class="summary-sub-line"><span>Em Horas:</span> <strong>${horasTotaisDecimal.toLocaleString('pt-BR', { minimumFractionDigits: 2, maximumFractionDigits: 2 })} h</strong></div>
                                <div class="summary-sub-line"><span>Relógio:</span> <strong>${textoHorasRelogio}</strong></div>
                            </div>
                        </div>

                        <div class="summary-card amber">
                            <div>
                                <div class="summary-label" style="color: #b45309;">Consumo de Arame</div>
                                <div class="summary-val" style="color: #92400e;">${totalMassa.toLocaleString('pt-BR', { minimumFractionDigits: 3, maximumFractionDigits: 3 })} kg</div>
                            </div>
                            <div class="summary-sub" style="border-top-color: #fde68a; color: #92400e;">
                                <div class="summary-sub-line"><span>Rolos (15kg):</span> <strong>${totalRolos15kg.toLocaleString('pt-BR', { minimumFractionDigits: 2, maximumFractionDigits: 2 })} un</strong></div>
                                <div class="summary-sub-line"><span>Barricas (250kg):</span> <strong>${totalBarricas250kg.toLocaleString('pt-BR', { minimumFractionDigits: 3, maximumFractionDigits: 3 })} un</strong></div>
                            </div>
                        </div>

                        <div class="summary-card cyan">
                            <div>
                                <div class="summary-label" style="color: #0369a1;">Consumo de Gás</div>
                                <div class="summary-val" style="color: #075985;">${totalGasL.toLocaleString('pt-BR', { minimumFractionDigits: 1, maximumFractionDigits: 1 })} L</div>
                            </div>
                            <div class="summary-sub" style="border-top-color: #bae6fd; color: #0369a1;">
                                <div class="summary-sub-line"><span>Metros Cúb.:</span> <strong>${totalGasM3.toLocaleString('pt-BR', { minimumFractionDigits: 3, maximumFractionDigits: 3 })} m³</strong></div>
                                <div class="summary-sub-line"><span>Cilindros (10m³):</span> <strong>≈ ${totalCilindros10m3.toLocaleString('pt-BR', { minimumFractionDigits: 1, maximumFractionDigits: 1 })} un</strong></div>
                            </div>
                        </div>

                        <div class="summary-card success">
                            <div>
                                <div class="summary-label" style="color: #16a34a;">Custo Consumíveis</div>
                                <div class="summary-val success">R$ ${totalCusto.toLocaleString('pt-BR', { minimumFractionDigits: 2, maximumFractionDigits: 2 })}</div>
                            </div>
                            <div class="summary-sub" style="border-top-color: #86efac; color: #15803d;">
                                <div class="summary-sub-line"><span>Arame (${percArame}%):</span> <strong>R$ ${totalCustoArame.toLocaleString('pt-BR', { minimumFractionDigits: 2, maximumFractionDigits: 2 })}</strong></div>
                                <div class="summary-sub-line"><span>Gás (${percGas}%):</span> <strong>R$ ${totalCustoGas.toLocaleString('pt-BR', { minimumFractionDigits: 2, maximumFractionDigits: 2 })}</strong></div>
                            </div>
                        </div>
                    </div>

                    <!-- PAINEL DE CORDÕES APLICADOS -->
                    ${listaZ.length > 0 ? `
                    <div class="z-report-box">
                        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 8px;">
                            <span style="font-weight: 800; font-size: 0.74em; color: #0f172a; text-transform: uppercase;">⚡ Cordões Aplicados no Equipamento (Z vs VS)</span>
                            <span style="font-size: 0.68em; background: #f1f5f9; color: #475569; padding: 2px 8px; border-radius: 8px; font-weight: 700;">${listaZ.length} tipo(s) no projeto</span>
                        </div>
                        <div class="z-report-grid">
                            ${listaZ.map(item => {
                const perc = totalLinear > 0 ? ((item.compTotal / totalLinear) * 100).toFixed(1) : 0;
                return `
                                <div class="z-mini-card">
                                    <div class="z-mini-row">
                                        <span style="font-size: 0.72em; color: #475569;">Perna Z: <strong style="color: var(--primary); font-size: 1.1em;">${item.z.toLocaleString('pt-BR', { minimumFractionDigits: 1 })} mm</strong></span>
                                        <span style="background: #e2e8f0; color: #0f172a; padding: 1px 5px; border-radius: 4px; font-weight: 800; font-size: 0.66em;">${perc}%</span>
                                    </div>
                                    <div class="z-mini-row" style="border-top: 1px dashed #e2e8f0; padding-top: 4px;">
                                        <span style="background: #fef3c7; color: #b45309; padding: 1px 5px; border-radius: 4px; font-weight: 800; font-size: 0.68em;">VS: ${item.vs.toLocaleString('pt-BR', { maximumFractionDigits: 0 })} mm/m</span>
                                        <strong style="font-size: 0.72em; color: #0f172a;">${(item.compTotal / 1000).toLocaleString('pt-BR', { minimumFractionDigits: 3, maximumFractionDigits: 3 })} m</strong>
                                    </div>
                                </div>`;
            }).join('')}
                        </div>
                    </div>
                    ` : ''}

                    <!-- 2. DETALHAMENTO DE PEÇAS -->
                    <h3 class="section-title" style="border-bottom: 2px solid #e2e8f0; padding-bottom: 6px;">🔩 Detalhamento Analítico por Subconjunto</h3>
                    <div>
            `;

            selecionados.forEach((conj, index) => {
                let uCusto = 0, uArame = 0, uGas = 0, uTempo = 0, uLinear = 0;
                let zMap = {};
                const qtd = parseInt(conj.quantidade) || 1;

                conj.soldas.forEach(s => {
                    const r = s.resultados_calculados;
                    uCusto += (parseFloat(r.custo_arame_brl || 0) + parseFloat(r.custo_gas_brl || 0));
                    uArame += parseFloat(r.massa_arame_kg || 0);
                    uGas += parseFloat(r.consumo_gas_litros || 0);
                    uTempo += parseFloat(r.tempo_arco_minutos || 0);
                    uLinear += parseFloat(r.comprimento_efetivo_mm || 0);

                    const z = parseFloat(s.perna_mm) || 0;
                    const vs = (parseFloat(r.velocidade_soldagem_cm_min) || 0) * 10;
                    zMap[z.toFixed(1)] = vs;
                });

                let tCusto = uCusto * qtd;
                let tArame = uArame * qtd;
                let tGas = uGas * qtd;
                let tTempo = uTempo * qtd;
                let tLinear = uLinear * qtd;

                let badgesHTML = Object.keys(zMap).map(z => `<span class="badge-pill">Z: ${z}mm ⚡ VS: ${zMap[z].toLocaleString('pt-BR', { maximumFractionDigits: 0 })} mm/m</span>`).join('');
                const imgHtml = (conj.imagem && conj.imagem.trim() !== '') ? `<img src="${conj.imagem}">` : `<span style="font-size: 0.58em; color: #94a3b8; text-align: center;">Sem Foto</span>`;

                html += `
                    <div class="item-row">
                        <div class="item-index">${index + 1}.</div>
                        <div class="item-img-box">${imgHtml}</div>
                        <div class="item-info">
                            <div class="item-code">${conj.codigo_conjunto} <span style="color: var(--primary); font-weight: 800; margin-left: 4px;">[${qtd}x na Máq.]</span></div>
                            <div class="item-desc">${conj.descricao}</div>
                            <div class="item-badges">${badgesHTML}</div>
                        </div>
                        
                        <!-- Coluna UNITÁRIA (1x) -->
                        <div class="data-col unit">
                            <div>
                                <span class="data-col-title">Unitário (1 Peça)</span>
                                <div class="data-line"><span>Linear:</span> <strong>${(uLinear / 1000).toLocaleString('pt-BR', { minimumFractionDigits: 3, maximumFractionDigits: 3 })} m</strong></div>
                                <div class="data-line"><span>Tempo (min):</span> <strong>${uTempo.toLocaleString('pt-BR', { minimumFractionDigits: 2, maximumFractionDigits: 2 })} min</strong></div>
                                <div class="data-line hours"><span>Tempo (hr):</span> <strong>${formatarHoras(uTempo)}</strong></div>
                                <div class="data-line"><span>Arame:</span> <strong>${uArame.toLocaleString('pt-BR', { minimumFractionDigits: 3, maximumFractionDigits: 3 })} kg</strong></div>
                                <div class="data-line"><span>Gás:</span> <strong>${uGas.toLocaleString('pt-BR', { minimumFractionDigits: 1, maximumFractionDigits: 1 })} L</strong></div>
                            </div>
                            <div class="data-line cost"><span>Custo Unit.:</span> <strong>R$ ${uCusto.toLocaleString('pt-BR', { minimumFractionDigits: 2, maximumFractionDigits: 2 })}</strong></div>
                        </div>
                        
                        <!-- Coluna TOTAL MÁQUINA (Qx) -->
                        <div class="data-col total">
                            <div>
                                <span class="data-col-title">Total Máquina (${qtd}x)</span>
                                <div class="data-line"><span>Linear:</span> <strong>${(tLinear / 1000).toLocaleString('pt-BR', { minimumFractionDigits: 3, maximumFractionDigits: 3 })} m</strong></div>
                                <div class="data-line"><span>Tempo (min):</span> <strong>${tTempo.toLocaleString('pt-BR', { minimumFractionDigits: 2, maximumFractionDigits: 2 })} min</strong></div>
                                <div class="data-line hours"><span>Tempo (hr):</span> <strong>${formatarHoras(tTempo)}</strong></div>
                                <div class="data-line"><span>Arame:</span> <strong>${tArame.toLocaleString('pt-BR', { minimumFractionDigits: 3, maximumFractionDigits: 3 })} kg</strong></div>
                                <div class="data-line"><span>Gás:</span> <strong>${tGas.toLocaleString('pt-BR', { minimumFractionDigits: 1, maximumFractionDigits: 1 })} L</strong></div>
                            </div>
                            <div class="data-line cost"><span>Custo Total:</span> <strong>R$ ${tCusto.toLocaleString('pt-BR', { minimumFractionDigits: 2, maximumFractionDigits: 2 })}</strong></div>
                        </div>
                    </div>
                `;
            });

            // 3. SEÇÃO FINAL: VISÃO GERAL DE INFORMAÇÕES E DADOS CONSOLIDADOS
            html += `
                    </div>
                    <div class="final-overview">
                        <h3 class="section-title">📋 Visão Geral de Informações e Dados Consolidados</h3>
                        <div class="overview-grid">
                            <div class="ov-box">
                                <div class="ov-box-title">📦 Logística de Suprimentos</div>
                                <div class="ov-row"><span>Massa Total Arame:</span> <strong>${totalMassa.toLocaleString('pt-BR', { minimumFractionDigits: 3 })} kg</strong></div>
                                <div class="ov-row"><span>Rolos (15 kg):</span> <strong>${totalRolos15kg.toLocaleString('pt-BR', { minimumFractionDigits: 2 })} un (${Math.ceil(totalRolos15kg)} int.)</strong></div>
                                <div class="ov-row"><span>Barricas (250 kg):</span> <strong>${totalBarricas250kg.toLocaleString('pt-BR', { minimumFractionDigits: 3 })} un</strong></div>
                                <div class="ov-row"><span>Volume Gás (L):</span> <strong>${totalGasL.toLocaleString('pt-BR', { minimumFractionDigits: 1 })} L</strong></div>
                                <div class="ov-row"><span>Cilindros Gás (10m³):</span> <strong>≈ ${totalCilindros10m3.toLocaleString('pt-BR', { minimumFractionDigits: 1 })} un</strong></div>
                            </div>

                            <div class="ov-box">
                                <div class="ov-box-title">⏱️ Tempos e Produtividade</div>
                                <div class="ov-row"><span>Tempo Total (Min):</span> <strong>${totalTempo.toLocaleString('pt-BR', { minimumFractionDigits: 2 })} min</strong></div>
                                <div class="ov-row"><span>Tempo Total (Hr Dec):</span> <strong>${horasTotaisDecimal.toLocaleString('pt-BR', { minimumFractionDigits: 2 })} h</strong></div>
                                <div class="ov-row"><span>Tempo Total (Relógio):</span> <strong>${horasInt}h ${minRest}m</strong></div>
                                <div class="ov-row"><span>Taxa Depos. Média:</span> <strong>${taxaDeposicaoMediaKgH.toLocaleString('pt-BR', { minimumFractionDigits: 2 })} kg/h</strong></div>
                            
                            </div>

                            <div class="ov-box" style="background: #f0fdf4; border-color: #bbf7d0;">
                                <div class="ov-box-title" style="color: #15803d; border-bottom-color: #86efac;">💰 Resumo Financeiro</div>
                                <div class="ov-row"><span>Custo Arame (${percArame}%):</span> <strong style="color: #15803d;">R$ ${totalCustoArame.toLocaleString('pt-BR', { minimumFractionDigits: 2 })}</strong></div>
                                <div class="ov-row"><span>Custo Gás (${percGas}%):</span> <strong style="color: #15803d;">R$ ${totalCustoGas.toLocaleString('pt-BR', { minimumFractionDigits: 2 })}</strong></div>
                                <div class="ov-row"><span>Custo por Metro Linear:</span> <strong>R$ ${custoPorMetro.toLocaleString('pt-BR', { minimumFractionDigits: 2 })} / m</strong></div>
                                <div class="ov-row"><span>Custo Hora (Insumos):</span> <strong>R$ ${custoPorHora.toLocaleString('pt-BR', { minimumFractionDigits: 2 })} / h</strong></div>
                                <div class="ov-row" style="border-top: 1px solid #86efac; margin-top: 4px; padding-top: 5px;">
                                    <span style="font-weight: 800; color: #15803d;">CUSTO PROJETADO:</span>
                                    <strong style="font-size: 1.08em; color: #15803d;">R$ ${totalCusto.toLocaleString('pt-BR', { minimumFractionDigits: 2 })}</strong>
                                </div>
                            </div>
                        </div>

                        <table class="ov-table">
                            <thead>
                                <tr>
                                    <th>Perna Z (mm)</th>
                                    <th style="text-align:center;">Passes</th>
                                    <th>VS Estimada</th>
                                    <th>Comprimento</th>
                                    <th>Massa Arame</th>
                                    <th>Tempo Arco</th>
                                    <th>Participação</th>
                                </tr>
                            </thead>
                            <tbody>
                                ${listaZ.map(item => {
                const perc = totalLinear > 0 ? ((item.compTotal / totalLinear) * 100).toFixed(1) : 0;
                return `
                                    <tr>
                                        <td><strong style="color: var(--primary);">${item.z.toLocaleString('pt-BR', { minimumFractionDigits: 1 })} mm</strong></td>
                                        <td style="text-align:center;">${item.passes}x</td>
                                        <td><strong>${item.vs.toLocaleString('pt-BR', { maximumFractionDigits: 0 })} mm/min</strong></td>
                                        <td>${(item.compTotal / 1000).toLocaleString('pt-BR', { minimumFractionDigits: 3 })} m</td>
                                        <td>${item.massaTotal.toLocaleString('pt-BR', { minimumFractionDigits: 3 })} kg</td>
                                        <td>${item.tempoTotal.toLocaleString('pt-BR', { minimumFractionDigits: 1 })} min (${(item.tempoTotal / 60).toLocaleString('pt-BR', { minimumFractionDigits: 2 })} h)</td>
                                        <td><strong>${perc}%</strong></td>
                                    </tr>`;
            }).join('')}
                            </tbody>
                        </table>
                    </div>
                </div>
            `;

            document.getElementById('print-area').innerHTML = html;

            document.querySelector('#modal-relatorio .modal-header').innerHTML = `
                <h3 style="color: var(--text-main); font-size: 1.2em; margin: 0;">Pré-visualização de Documento Oficial</h3>
                <button class="btn-close" style="margin-left: 15px;" onclick="fecharModal('modal-relatorio')">&times;</button>
            `;

            abrirModal('modal-relatorio');
        }

    </script>

</body>

</html>