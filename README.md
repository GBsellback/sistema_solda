# Sistema de Gestão de Manutenção Industrial (`sistema_manutencao`)

Aplicação web completa em PHP e MySQL para controle de manutenção industrial, gestão de ativos e setores, ordens de manutenção (OM), cronograma preventivo, tarefas operacionais, almoxarifado de peças, solicitações de compra e Business Intelligence (BI) com indicadores de confiabilidade alinhados à norma **NBR 5462**.

## Principais Módulos e Funcionalidades

* **Dashboard & BI Industrial (`views/dashboard.php`):**
  * Cálculo em tempo real de **Disponibilidade Inerente ($A_i$)**, **MTBF** (Tempo Médio Entre Falhas) e **MTTR** (Tempo Médio Para Reparo).
  * Consolidação hierárquica em 3 níveis: **Nível 1 (Equipamento)**, **Nível 2 (Setor)** ponderado por horas reais e **Nível 3 (Fábrica Geral)** em série sobre os setores produtivos influentes.
  * Contabilização automática em tempo real de paradas em OMs de **Corretiva Não Programada** abertas, respeitando dias úteis (segunda a sábado) e o turno diário de cada máquina (`horas_disponiveis_dia`).
  * Painel gráfico interativo com modos **Grade** e **Apresentação**, análise evolutiva diária/mensal, comparativos por setor, ranking de máquinas críticas e exportação de gráficos em PNG.

* **Ordens de Manutenção (`views/oms.php`, `views/oms_concluidas.php`, `views/imprimir_os.php`):**
  * Abertura, edição, atribuição de técnico, conclusão, reabertura e exclusão de OMs (*Preventiva*, *Corretiva Programada*, *Corretiva Não Programada* e *Melhoria/Instalação*).
  * Geração de OMs em lote (`gerar_om_lote.php`) e histórico dedicado de OMs concluídas com suporte à edição pós-fechamento.
  * Impressão padronizada em folha **A4 de página única** seguindo o formulário oficial `10.13`.

* **Cronograma Preventivo (`views/cronograma.php`):**
  * Planejamento de rotinas preventivas por equipamento com execução direta, clonagem de cronogramas (`clonar_cronograma.php`) e geração de relatórios específicos.

* **Gestão de Ativos e Setores (`views/maquinas.php`):**
  * Cadastro completo de máquinas e setores com classificação de criticidade, horas disponíveis por dia e definição de influência na disponibilidade geral da fábrica.
  * Exportação da base de ativos (`exportar_ativos.php`).

* **Solicitações de Compra (`views/compras.php`):**
  * Controle de requisições de compra vinculadas a ativos e setores, com acompanhamento de status e análise de custos.

* **Almoxarifado e Histórico de Estoque (`views/estoque.php`, `views/historico_estoque.php`):**
  * Controle de peças de reposição, atualização de saldo e rastreamento completo de entradas, saídas e ajustes no histórico de movimentações.

* **Gestão de Tarefas da Manutenção (`views/tarefas.php`, `views/tarefas_concluidas.php`):**
  * Acompanhamento de tarefas operacionais diárias da equipe com fluxo de conclusão e arquivo de tarefas finalizadas.

* **Central de Relatórios (`includes/modal_relatorio.php`):**
  * Geração de relatórios de Ordens de Manutenção (`gerar_relatorio_om.php`), Cronograma Preventivo (`gerar_relatorio_cronograma.php`) e Relatórios Gerenciais Customizados (`gerar_relatorio_customizado.php`).

## Tecnologias Utilizadas

* **Back-end:** PHP 8+ (PDO)
* **Banco de Dados:** MySQL / MariaDB (`fabrica_om`)
* **Front-end:** HTML5, CSS3 (`assets/css/style.css`), JavaScript (ES6+), Bootstrap 5.3 e Bootstrap Icons
* **Visualização de Dados:** Chart.js

## Estrutura do Projeto

```text
sistema_manutencao/
├── index.php                                  # Ponto de entrada / redirecionamento inicial
├── fabrica_om.sql                             # Script principal de criação do banco de dados
├── README.md                                  # Documentação do projeto
├── assets/
│   └── css/
│       └── style.css                          # Estilos do sistema e layout de impressão A4
├── config/
│   ├── conexao.php                            # Conexão PDO com o banco fabrica_om
│   ├── indicadores.php                        # Motor de cálculo (Ai, MTBF, MTTR e séries temporais)
│   └── setores_helper.php                     # Normalização e regras de influência dos setores
├── database/
│   └── migracao_setores.sql                   # Script de migração e padronização de setores
├── includes/
│   ├── header.php                             # Cabeçalho e navegação global
│   ├── footer.php                             # Rodapé e scripts compartilhados
│   └── modal_relatorio.php                    # Modal central de geração de relatórios
├── views/
│   ├── dashboard.php                          # Painel executivo e gráficos de BI
│   ├── oms.php                                # Ordens de Manutenção ativas
│   ├── oms_concluidas.php                     # Histórico de OMs concluídas
│   ├── imprimir_os.php                        # Impressão A4 padronizada (Formulário 10.13)
│   ├── cronograma.php                         # Cronograma de manutenção preventiva
│   ├── maquinas.php                           # Cadastro de ativos e setores
│   ├── compras.php                            # Módulo de solicitações de compra
│   ├── estoque.php                            # Controle de almoxarifado
│   ├── historico_estoque.php                  # Log de movimentações de estoque
│   ├── tarefas.php                            # Tarefas pendentes da equipe
│   └── tarefas_concluidas.php                 # Histórico de tarefas concluídas
└── controllers/
    ├── salvar_os.php                          # Abertura de OMs
    ├── editar_om.php                          # Edição de OMs abertas
    ├── editar_om_concluida.php                # Edição de OMs concluídas
    ├── concluir_os.php                        # Fechamento de OM e registro de tempo/peças
    ├── reabrir_om.php                         # Reabertura de OMs concluídas
    ├── excluir_om.php                         # Exclusão de OMs
    ├── atualizar_tecnico_om.php               # Atribuição de técnico responsável
    ├── gerar_om_lote.php                      # Geração de OMs em lote
    ├── editar_cronograma.php                  # Edição de itens do cronograma
    ├── executar_cronograma.php                # Execução de rotina preventiva
    ├── clonar_cronograma.php                  # Clonagem de cronogramas entre ativos
    ├── excluir_cronograma.php                 # Remoção de itens do cronograma
    ├── salvar_ativo.php / editar_ativo.php / excluir_ativo.php / exportar_ativos.php
    ├── salvar_setor.php / editar_setor.php / excluir_setor.php
    ├── salvar_compra.php / editar_compra.php / excluir_compra.php
    ├── salvar_estoque.php / editar_estoque.php / atualizar_estoque.php / excluir_estoque.php
    ├── salvar_tarefa.php / editar_tarefa.php / concluir_tarefa.php / excluir_tarefa.php
    ├── gerar_relatorio_om.php                 # Relatório de Ordens de Manutenção
    ├── gerar_relatorio_cronograma.php         # Relatório de Cronograma Preventivo
    └── gerar_relatorio_customizado.php        # Relatório Gerencial Customizado
```

## Como Executar Localmente

1. **Clonar o repositório:**
   ```bash
   git clone https://github.com/GBsellback/sistema_manutencao.git
   ```

2. **Configurar o servidor local (XAMPP / Laragon / Apache + MySQL):**
   * Copie a pasta do projeto para o diretório público do servidor web (ex.: `C:\xampp\htdocs\sistema_manutencao`).
   * Inicie os serviços **Apache** e **MySQL**.

3. **Importar o banco de dados:**
   * Acesse o **phpMyAdmin** (`http://localhost/phpmyadmin`).
   * Crie o banco de dados `fabrica_om` e importe o arquivo `fabrica_om.sql`.
   * Caso necessário para atualização de bases anteriores, execute também `database/migracao_setores.sql`.

4. **Conferir a conexão:**
   * Verifique as credenciais em `config/conexao.php` (padrão local: host `localhost`, usuário `root`, senha vazia, banco `fabrica_om`).

5. **Acessar o sistema:**
   * Abra no navegador: `http://localhost/sistema_manutencao/`

## Metodologia dos Indicadores (NBR 5462)

O motor de cálculo (`config/indicadores.php`) segue as diretrizes da norma **ABNT NBR 5462** (Confiabilidade e Mantenabilidade) e estrutura os indicadores em **3 níveis hierárquicos**, com regras específicas para calendário operacional, tipos de OM e paradas em andamento.

### 1. Hierarquia de Cálculo da Disponibilidade

* **Nível 1 — Equipamento Individual ($A_i$):**
  Calcula a Disponibilidade Inerente de cada máquina a partir do seu tempo de operação efetiva e do tempo parado em manutenção corretiva não programada:
  $$\text{MTBF} = \frac{\text{Tempo de Operação Efetiva}}{\text{Nº de Falhas Corretivas}}$$
  $$\text{MTTR} = \frac{\text{Tempo Total Parado}}{\text{Nº de Falhas Corretivas}}$$
  $$A_i = \left(\frac{\text{MTBF}}{\text{MTBF} + \text{MTTR}}\right) \times 100 = \left(\frac{\text{Tempo de Operação Efetiva}}{\text{Tempo Disponível Programado}}\right) \times 100$$

* **Nível 2 — Setor (Ponderado por Horas Reais):**
  Consolida as máquinas do setor ponderando pelas horas efetivamente operadas e paradas do conjunto, refletindo a perda real de capacidade instalada sem mascarar paradas:
  $$A_{i\text{ (Setor)}} = \left[\frac{\sum \text{Operação Efetiva}}{\sum \text{Operação Efetiva} + \sum \text{Tempo Parado}}\right] \times 100$$

* **Nível 3 — Fábrica Geral (Em Série sobre Setores Influentes):**
  Consolida a Disponibilidade Geral da planta em série sobre os setores produtivos configurados com `influencia_disponibilidade = 1`, mantendo setores de apoio (`influencia_disponibilidade = 0`) isolados para não distorcer o índice produtivo:
  $$A_{\text{geral}} = \left(\prod_{k=1}^{n} \frac{A_{i\text{ (Setor } k)}}{100}\right) \times 100$$

### 2. Calendário Operacional e Tempo Disponível

* **Dias Úteis:** o sistema considera a operação de **segunda a sábado**, excluindo automaticamente domingos (`w == 0`).
* **Turno Diário por Ativo:** o tempo disponível programado de cada máquina respeita o campo `ativos.horas_disponiveis_dia` (ex.: 8h, 16h ou 24h), garantindo que paradas e operação nunca ultrapassem o teto diário daquele equipamento.
* **Janela de Referência:** no mês vigente, o cálculo acompanha os dias decorridos até o instante atual (`America/Sao_Paulo`); em meses anteriores encerrados, considera o período completo do mês.

### 3. Contabilização em Tempo Real de OMs Abertas

* Ordens de **Corretiva Não Programada** com `status = 'Aberta'` têm seu tempo parado calculado dinamicamente desde `data_abertura` até o momento atual (ou até o limite do mês consultado), fatiado dia a dia pelo calendário operacional (sem domingos e limitado a `horas_disponiveis_dia`).
* Assim que a OM é finalizada (`status = 'Concluída'`), o valor definitivo gravado no fechamento (`tempo_reparo`) passa a compor o indicador.

### 4. Escopo de Tipos de OM por Indicador

| Indicador / Visão | Tipos de OM Contabilizados |
| :--- | :--- |
| **Disponibilidade ($A_i$), MTBF, MTTR e Ranking de Paradas** | Apenas **Corretiva Não Programada** |
| **Proporção Preventiva vs. Corretiva** | **Preventiva**, **Corretiva Programada** e **Corretiva Não Programada** |
| **Custos e Tempo Investido por Tipo** | Todos os 4 tipos (*Preventiva*, *Corretiva Programada*, *Corretiva Não Programada* e *Melhoria/Instalação*) |

## Autor

Desenvolvido por **Gabriel Ramires Berle**.
