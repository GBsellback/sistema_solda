<?php
// backend/models/Conjunto.php

class Conjunto {
    // Tipagem das propriedades (usando ? para indicar que podem ser nulas)
    public ?int $id;
    public ?int $id_maquina;
    public ?string $codigo_conjunto;
    public ?string $descricao;

    /**
     * Construtor opcional para instanciar o objeto já com os dados.
     * Tipado com ?int e ?string
     */
    public function __construct(?int $id_maquina = null, ?string $codigo_conjunto = null, ?string $descricao = null, ?int $id = null) {
        $this->id = $id;
        $this->id_maquina = $id_maquina;
        $this->codigo_conjunto = $codigo_conjunto;
        $this->descricao = $descricao;
    }

    /**
     * Método para preencher (hidratar) as propriedades do objeto 
     * a partir de um array associativo ou de um JSON decodificado (vinda do React).
     * Tipado com array na entrada e void no retorno (pois não retorna nada).
     */
    public function preencherComArray(array $dados): void {
        if (isset($dados['id'])) {
            $this->id = (int) $dados['id'];
        }
        if (isset($dados['id_maquina'])) {
            $this->id_maquina = (int) $dados['id_maquina'];
        }
        if (isset($dados['codigo_conjunto'])) {
            $this->codigo_conjunto = htmlspecialchars(strip_tags($dados['codigo_conjunto']));
        }
        if (isset($dados['descricao'])) {
            $this->descricao = htmlspecialchars(strip_tags($dados['descricao']));
        }
    }

    /**
     * Valida se os campos obrigatórios para criação estão preenchidos.
     * Atende aos requisitos estruturais da tabela no banco de dados.
     * Tipado para retornar um booleano (true) ou um array de erros.
     */
    public function validar(): bool|array {
        $erros = [];

        if (empty($this->id_maquina)) {
            $erros[] = "O vínculo com a Máquina (id_maquina) é obrigatório.";
        }
        if (empty($this->codigo_conjunto)) {
            $erros[] = "O Código do Conjunto (Desenho/Peça) é obrigatório.";
        }
        if (empty($this->descricao)) {
            $erros[] = "A Descrição do conjunto é obrigatória.";
        }

        // Retorna true se não houver erros, ou a lista de erros caso existam
        return empty($erros) ? true : $erros;
    }

    /**
     * Converte o objeto para um Array Associativo.
     * Útil para formatar a resposta JSON que será enviada de volta ao frontend (React).
     * Tipado para retornar um array.
     */
    public function paraArray(): array {
        return [
            "id" => $this->id,
            "id_maquina" => $this->id_maquina,
            "codigo_conjunto" => $this->codigo_conjunto,
            "descricao" => $this->descricao
        ];
    }
}
?>