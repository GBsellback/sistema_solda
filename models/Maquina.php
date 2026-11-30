<?php
// backend/models/Maquina.php

class Maquina {
    // Tipagem das propriedades (usando ? para indicar que podem ser nulas)
    public ?int $id;
    public ?string $codigo_maquina;
    public ?string $descricao;
    public ?string $data_cadastro;

    /**
     * Construtor opcional para instanciar o objeto já com os dados.
     * Tipado com ?string e ?int
     */
    public function __construct(?string $codigo_maquina = null, ?string $descricao = null, ?int $id = null, ?string $data_cadastro = null) {
        $this->id = $id;
        $this->codigo_maquina = $codigo_maquina;
        $this->descricao = $descricao;
        $this->data_cadastro = $data_cadastro;
    }

    /**
     * Método para preencher (hidratar) as propriedades do objeto 
     * a partir de um array associativo (como o $_POST ou JSON decodificado do React).
     * Tipado com array na entrada e void no retorno.
     */
    public function preencherComArray(array $dados): void {
        if (isset($dados['id'])) {
            $this->id = (int) $dados['id'];
        }
        if (isset($dados['codigo_maquina'])) {
            $this->codigo_maquina = htmlspecialchars(strip_tags($dados['codigo_maquina']));
        }
        if (isset($dados['descricao'])) {
            $this->descricao = htmlspecialchars(strip_tags($dados['descricao']));
        }
        if (isset($dados['data_cadastro'])) {
            $this->data_cadastro = htmlspecialchars(strip_tags($dados['data_cadastro']));
        }
    }

    /**
     * Valida se os campos obrigatórios estão preenchidos.
     * O id e a data_cadastro não são validados aqui pois são gerados automaticamente pelo MariaDB.
     * Tipado para retornar um booleano ou um array.
     */
    public function validar(): bool|array {
        $erros = [];

        if (empty($this->codigo_maquina)) {
            $erros[] = "O Código da Máquina é obrigatório.";
        }
        if (empty($this->descricao)) {
            $erros[] = "A Descrição da Máquina é obrigatória.";
        }

        // Retorna true se não houver erros, ou a lista de erros caso existam
        return empty($erros) ? true : $erros;
    }

    /**
     * Converte o objeto para um Array Associativo.
     * Essencial para formatar a resposta da sua API RESTful em JSON para o React.
     * Tipado para retornar array.
     */
    public function paraArray(): array {
        return [
            "id" => $this->id,
            "codigo_maquina" => $this->codigo_maquina,
            "descricao" => $this->descricao,
            "data_cadastro" => $this->data_cadastro
        ];
    }
}
?>