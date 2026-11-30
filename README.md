# 🔥 Sistema de Solda (`sistema_solda`)

![Status](https://img.shields.io/badge/status-em%20desenvolvimento-yellow)
![PHP](https://img.shields.io/badge/PHP-7.4%2B-777BB4?logo=php&logoColor=white)
![Arquitetura](https://img.shields.io/badge/Arquitetura-MVC%20%2B%20Services-blue)
![API](https://img.shields.io/badge/API-REST%20JSON-green)

O **Sistema de Solda** é uma aplicação web desenvolvida em **PHP** para o gerenciamento completo de estruturas industriais de soldagem. O sistema centraliza o cadastro de máquinas, a organização hierárquica em árvore de conjuntos, a parametrização técnica e um motor de cálculo dedicado para apuração de métricas de soldagem.

---

## 📑 Sumário

- [Visão Geral](#-visão-geral)
- [Funcionalidades Principais](#-funcionalidades-principais)
- [Arquitetura do Projeto](#-arquitetura-do-projeto)
- [Estrutura de Diretórios](#-estrutura-de-diretórios)
- [Tecnologias Utilizadas](#-tecnologias-utilizadas)
- [Pré-requisitos](#-pré-requisitos)
- [Instalação e Configuração](#-instalação-e-configuração)
- [Como Usar](#-como-usar)
- [Documentação da API](#-documentação-da-api)
- [Motor de Cálculo](#-motor-de-cálculo)
- [Manutenção e Boas Práticas](#-manutenção-e-boas-práticas)
- [Resolução de Problemas (Troubleshooting)](#-resolução-de-problemas-troubleshooting)
- [Contribuição](#-contribuição)
- [Licença](#-licença)

---

## 🎯 Visão Geral

Em ambientes industriais e de engenharia de processos, calcular e padronizar operações de solda exige rastreabilidade entre equipamentos, subconjuntos e parâmetros técnicos. O `sistema_solda` resolve esse desafio oferecendo:

- **Centralização de dados:** Máquinas, conjuntos e parâmetros armazenados de forma estruturada.
- **Visão hierárquica:** Navegação em árvore entre máquinas e seus respectivos conjuntos.
- **Cálculo automatizado:** Camada isolada (`MotorCalculoService`) para garantir consistência nas regras de negócio e cálculos técnicos de soldagem.
- **Interface unificada:** Frontend leve e reativo em `index.php` comunicando-se de forma assíncrona com o backend via `api.php`.

---

## 📋 Funcionalidades Principais

| Módulo | Responsável | Descrição |
| :--- | :--- | :--- |
| **Máquinas** | `MaquinaController` / `Maquina` | Cadastro, consulta, atualização e remoção de máquinas industriais. |
| **Árvore de Máquinas** | `ArvoreMaquinaController` | Montagem e gerenciamento da estrutura hierárquica entre máquinas e conjuntos. |
| **Conjuntos** | `ConjuntoController` / `Conjunto` | Controle dos conjuntos/componentes vinculados às máquinas. |
| **Parâmetros Base** | `ParametroController` / `ParametroBase` | Gestão de parâmetros técnicos utilizados como base para os cálculos de soldagem. |
| **Solda por Conjunto** | `SoldaController` / `SoldaConjunto` | Registro e manutenção das especificações de solda aplicadas a cada conjunto. |
| **Motor de Cálculo** | `MotorCalculoService` | Processamento das regras de negócio, consolidação de parâmetros e cálculos de soldagem. |

---

## 🏗️ Arquitetura do Projeto

O projeto utiliza uma arquitetura **MVC (Model-View-Controller)** enriquecida com uma camada de **Services**, separando claramente responsabilidades:

```text
[ Frontend (index.php) ]
          │
          ▼  (Requisições HTTP / AJAX / Fetch)
[ Roteador da API (api.php) ]
          │
          ▼
[ Controllers (controllers/*) ] ──► [ Services (services/MotorCalculoService.php) ]
          │
          ▼
[ Models (models/*) ]
          │
          ▼
[ Banco de Dados (config/Database.php) ]
```

- **View (`index.php`):** Interface gráfica do usuário, responsável pela interação visual e consumo da API.
- **Roteamento (`api.php`):** Ponto único de entrada para requisições REST, delegando as ações aos controladores correspondentes.
- **Controllers (`controllers/`):** Recebem as requisições, validam os dados de entrada, acionam models/services e retornam respostas formatadas (JSON).
- **Models (`models/`):** Representam as entidades do domínio e encapsulam as operações de persistência no banco de dados.
- **Services (`services/`):** Concentram regras de negócio complexas e cálculos técnicos independentes da camada de controle.
- **Config (`config/`):** Gerencia a conexão e as configurações do banco de dados.

---

## 📂 Estrutura de Diretórios

```text
sistema_solda/
├── api.php                              # Ponto de entrada e roteamento da API REST
├── index.php                            # Interface principal da aplicação (HTML/CSS/JS)
├── README.md                            # Documentação completa do projeto
├── config/
│   └── Database.php                     # Classe de conexão com o banco de dados
├── controllers/
│   ├── ArvoreMaquinaController.php      # Controlador da árvore hierárquica de máquinas
│   ├── ConjuntoController.php           # Controlador de conjuntos
│   ├── MaquinaController.php            # Controlador de máquinas
│   ├── ParametroController.php          # Controlador de parâmetros base
│   └── SoldaController.php              # Controlador de soldas por conjunto
├── models/
│   ├── Conjunto.php                     # Entidade e persistência de Conjunto
│   ├── Maquina.php                      # Entidade e persistência de Máquina
│   ├── ParametroBase.php                # Entidade e persistência de Parâmetros Base
│   └── SoldaConjunto.php                # Entidade e persistência de Solda por Conjunto
├── services/
│   └── MotorCalculoService.php          # Serviço com o motor de cálculo de soldagem
└── backend/
    └── controllers/
        └── ArvoreMaquinaController.php  # Controlador auxiliar/legado da árvore de máquinas
```

---

## 🛠️ Tecnologias Utilizadas

- **Backend:** PHP (Orientado a Objetos)
- **Frontend:** HTML5, CSS3 e JavaScript (integrados em `index.php`)
- **Comunicação:** API REST (JSON) via `api.php`
- **Banco de Dados:** Banco de dados relacional (MySQL / MariaDB ou compatível via PDO/MySQLi em `config/Database.php`)

---

## 🚀 Pré-requisitos

Antes de iniciar, certifique-se de ter o seguinte ambiente instalado:

- **PHP** `7.4` ou superior (recomendado `8.x`) com extensões de banco de dados habilitadas (`pdo_mysql` ou `mysqli`).
- **Servidor Web:** Apache, Nginx ou o servidor embutido do PHP (ambientes como **XAMPP**, **Laragon** ou **WAMP** funcionam perfeitamente).
- **SGBD:** MySQL ou MariaDB.
- **Git** (opcional, para versionamento e clonagem).

---

## ⚙️ Instalação e Configuração

### 1. Clone o repositório
```bash
git clone https://github.com/gbsellback/sistema_solda.git
cd sistema_solda
```

### 2. Configure o Banco de Dados
1. Crie um banco de dados no seu servidor MySQL/MariaDB.
2. Importe o script SQL de criação das tabelas (caso possua o dump do banco).
3. Abra o arquivo `config/Database.php` e atualize as credenciais de conexão conforme o seu ambiente:
   - **Host** (ex.: `localhost` ou `127.0.0.1`)
   - **Nome do banco de dados**
   - **Usuário**
   - **Senha**

### 3. Inicie a Aplicação

#### Opção A: Servidor embutido do PHP (Rápido para desenvolvimento)
Na raiz do projeto, execute:
```bash
php -S localhost:8000
```
Acesse no navegador: `http://localhost:8000`

#### Opção B: XAMPP / Laragon / WAMP
1. Copie a pasta `sistema_solda` para o diretório público do seu servidor (ex.: `htdocs/sistema_solda` no XAMPP ou `www/sistema_solda` no Laragon).
2. Inicie os serviços **Apache** e **MySQL**.
3. Acesse no navegador: `http://localhost/sistema_solda/`

---

## 💻 Como Usar

1. **Cadastre os Parâmetros Base:** Configure inicialmente os parâmetros técnicos de soldagem que servirão de referência para os cálculos.
2. **Cadastre as Máquinas:** Registre as máquinas disponíveis no sistema.
3. **Estruture os Conjuntos:** Vincule os conjuntos às máquinas e utilize a visualização em árvore para navegar pela hierarquia.
4. **Configure as Soldas por Conjunto:** Informe as especificações de solda para cada conjunto.
5. **Consulte os Cálculos:** O `MotorCalculoService` processará automaticamente os dados cadastrados com base nos parâmetros base configurados.

---

## 🔌 Documentação da API

Todas as operações de CRUD e cálculos são centralizadas pelo arquivo `api.php`. O frontend envia requisições HTTP (`GET`, `POST`, `PUT`, `DELETE`) que são roteadas para os seguintes controladores:

- **Máquinas:** `MaquinaController`
- **Árvore de Máquinas:** `ArvoreMaquinaController`
- **Conjuntos:** `ConjuntoController`
- **Parâmetros Base:** `ParametroController`
- **Soldas:** `SoldaController`

> **Dica:** Para consultar os nomes exatos das rotas, parâmetros esperados e formatos de resposta JSON, verifique o arquivo `api.php` e os métodos públicos de cada controlador em `controllers/`.

---

## 🧮 Motor de Cálculo

O arquivo `services/MotorCalculoService.php` concentra a inteligência de cálculo do sistema. Manter essa lógica isolada na camada de serviços garante:

- **Reutilização:** Pode ser acionado por diferentes controladores (`SoldaController`, `ConjuntoController`, `ArvoreMaquinaController`).
- **Manutenibilidade:** Alterações em fórmulas ou regras de engenharia são feitas em um único lugar, sem impactar a interface ou a camada de banco de dados.
- **Testabilidade:** Facilita a validação isolada dos resultados gerados.

---

## 📝 Manutenção e Boas Práticas

- **Arquivo duplicado detectado:** O projeto possui `controllers/ArvoreMaquinaController.php` e `backend/controllers/ArvoreMaquinaController.php`. Recomenda-se verificar qual versão está ativa no roteamento (`api.php`) e remover a versão legada para evitar conflitos durante manutenções futuras.
- **Segurança:** Evite versionar senhas reais de produção no arquivo `config/Database.php`. Sempre que possível, utilize variáveis de ambiente (`.env`).
- **Frontend modular:** Como `index.php` concentra toda a interface (~125 KB), considere futuramente separar estilos (`.css`) e scripts (`.js`) em uma pasta `assets/` para facilitar a leitura e o cache do navegador.

---

## 🩺 Resolução de Problemas (Troubleshooting)

- **Erro de conexão com o banco de dados:**
  - Verifique se o serviço do MySQL/MariaDB está em execução.
  - Confirme se host, nome do banco, usuário e senha em `config/Database.php` estão corretos.
- **Erro `404` ou falha nas requisições da API:**
  - Certifique-se de que o caminho base no navegador corresponde à pasta onde `api.php` está hospedado.
  - Abra o console do navegador (`F12` > aba *Network/Rede*) para inspecionar a resposta exata de `api.php`.
- **Página em branco ou erro `500`:**
  - Verifique os logs de erro do PHP/Apache para identificar possíveis extensões ausentes ou erros de sintaxe.

---

## 🤝 Contribuição

Contribuições são bem-vindas! Para colaborar com o projeto:

1. Faça um **fork** do repositório.
2. Crie uma branch para sua feature ou correção:
   ```bash
   git checkout -b feature/minha-melhoria
   ```
3. Faça o commit das suas alterações:
   ```bash
   git commit -m "feat: descreva sua melhoria"
   ```
4. Envie para o repositório remoto:
   ```bash
   git push origin feature/minha-melhoria
   ```
5. Abra um **Pull Request** detalhando as mudanças propostas.

---

## 📄 Licença

Este projeto é distribuído sob licença privada/interna (altere para **MIT** ou outra licença de sua preferência, caso o repositório seja público).
