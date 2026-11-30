<?php
// backend/models/SoldaConjunto.php

class SoldaConjunto {
    // Tipagem das propriedades (usando ? para indicar que podem ser nulas antes de persistir)
    public ?int $id;
    public ?int $id_conjunto;
    public ?int $id_parametro;
    public ?string $identificacao;
    public ?float $perna_mm;
    public ?float $comprimento_mm;
    public ?int $quantidade;

    /**
     * Construtor opcional para inicialização rápida.
     * Tipado com ?int, ?string e ?float
     */
    public function __construct(
        ?int $id_conjunto = null, 
        ?int $id_parametro = null, 
        ?string $identificacao = null, 
        ?float $perna_mm = null, 
        ?float $comprimento_mm = null, 
        int $quantidade = 1, 
        ?int $id = null
    ) {
        $this->id = $id;
        $this->id_conjunto = $id_conjunto;
        $this->id_parametro = $id_parametro;
        $this->identificacao = $identificacao;
        $this->perna_mm = $perna_mm;
        $this->comprimento_mm = $comprimento_mm;
        $this->quantidade = $quantidade;
    }

    /**
     * Preenche as propriedades a partir de um array associativo.
     * Tipado com array na entrada e void no retorno.
     */
    public function preencherComArray(array $dados): void {
        if (isset($dados['id'])) {
            $this->id = (int) $dados['id'];
        }
        if (isset($dados['id_conjunto'])) {
            $this->id_conjunto = (int) $dados['id_conjunto'];
        }
        if (isset($dados['id_parametro'])) {
            $this->id_parametro = (int) $dados['id_parametro'];
        }
        if (isset($dados['identificacao'])) {
            $this->identificacao = htmlspecialchars(strip_tags($dados['identificacao']));
        }
        if (isset($dados['perna_mm'])) {
            $this->perna_mm = (float) $dados['perna_mm'];
        }
        if (isset($dados['comprimento_mm'])) {
            $this->comprimento_mm = (float) $dados['comprimento_mm'];
        }
        
        // Mantém a regra do banco de dados (DEFAULT 1) caso a quantidade venha vazia
        $this->quantidade = isset($dados['quantidade']) && $dados['quantidade'] > 0 ? (int) $dados['quantidade'] : 1;
    }

    /**
     * Valida as regras de negócio para inserção de um novo cordão.
     * Retorna booleano ou array de erros.
     */
    public function validar(): bool|array {
        $erros = [];

        if (empty($this->id_conjunto)) {
            $erros[] = "A solda deve obrigatoriamente estar vinculada a um Conjunto (id_conjunto).";
        }
        if (empty($this->id_parametro)) {
            $erros[] = "A solda deve obrigatoriamente estar vinculada a um Parâmetro de Máquina/Custo (id_parametro).";
        }
        if (empty($this->identificacao)) {
            $erros[] = "A identificação do cordão de solda é obrigatória (ex: 'Solda 1 - Orelha').";
        }
        if (empty($this->perna_mm) || $this->perna_mm <= 0) {
            $erros[] = "A dimensão da Perna (cateto) deve ser maior que zero milímetros.";
        }
        if (empty($this->comprimento_mm) || $this->comprimento_mm <= 0) {
            $erros[] = "O Comprimento do cordão deve ser maior que zero milímetros.";
        }
        if ($this->quantidade < 1) {
            $erros[] = "A Quantidade multiplicadora do cordão deve ser no mínimo 1.";
        }

        return empty($erros) ? true : $erros;
    }

    /**
     * Formata o objeto para Array Associativo, facilitando o envio em JSON.
     * Retorna array.
     */
    public function paraArray(): array {
        return [
            "id" => $this->id,
            "id_conjunto" => $this->id_conjunto,
            "id_parametro" => $this->id_parametro,
            "identificacao" => $this->identificacao,
            "perna_mm" => $this->perna_mm,
            "comprimento_mm" => $this->comprimento_mm,
            "quantidade" => $this->quantidade
        ];
    }
}
?>