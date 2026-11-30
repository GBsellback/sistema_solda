<?php
// backend/models/ParametroBase.php

class ParametroBase {
    // Tipagem das propriedades (usando ? para indicar que podem ser nulas)
    public ?int $id;
    public ?string $nome_configuracao;
    public ?float $diametro_arame_mm;
    public ?float $preco_arame_kg;
    public ?float $preco_gas_litro;
    public ?float $vaa_m_min;
    public ?float $vazao_gas_l_min;
    public ?float $eficiencia;
    public ?float $fator_k; // <-- Novo campo incluído!
    public ?string $data_atualizacao;

    /**
     * Construtor opcional.
     * Totalmente tipado com os padrões definidos.
     */
    public function __construct(
        ?string $nome_configuracao = null, 
        ?float $diametro_arame_mm = null, 
        ?float $preco_arame_kg = null, 
        ?float $preco_gas_litro = null, 
        ?float $vaa_m_min = null, 
        ?float $vazao_gas_l_min = null, 
        ?float $eficiencia = 0.90, 
        ?float $fator_k = 1.15,
        ?int $id = null, 
        ?string $data_atualizacao = null
    ) {
        $this->id = $id;
        $this->nome_configuracao = $nome_configuracao;
        $this->diametro_arame_mm = $diametro_arame_mm;
        $this->preco_arame_kg = $preco_arame_kg;
        $this->preco_gas_litro = $preco_gas_litro;
        $this->vaa_m_min = $vaa_m_min;
        $this->vazao_gas_l_min = $vazao_gas_l_min;
        $this->eficiencia = $eficiencia;
        $this->fator_k = $fator_k;
        $this->data_atualizacao = $data_atualizacao;
    }

    /**
     * Preenche as propriedades do objeto a partir de um array associativo.
     * Tipado com array de entrada e void no retorno.
     */
    public function preencherComArray(array $dados): void {
        if (isset($dados['id'])) $this->id = (int) $dados['id'];
        
        if (isset($dados['nome_configuracao'])) {
            $this->nome_configuracao = htmlspecialchars(strip_tags($dados['nome_configuracao']));
        }
        if (isset($dados['diametro_arame_mm'])) $this->diametro_arame_mm = (float) $dados['diametro_arame_mm'];
        if (isset($dados['preco_arame_kg'])) $this->preco_arame_kg = (float) $dados['preco_arame_kg'];
        if (isset($dados['preco_gas_litro'])) $this->preco_gas_litro = (float) $dados['preco_gas_litro'];
        if (isset($dados['vaa_m_min'])) $this->vaa_m_min = (float) $dados['vaa_m_min'];
        if (isset($dados['vazao_gas_l_min'])) $this->vazao_gas_l_min = (float) $dados['vazao_gas_l_min'];
        
        // Mantém a eficiência e fator K padrão se não for enviado
        $this->eficiencia = isset($dados['eficiencia']) && $dados['eficiencia'] !== '' ? (float) $dados['eficiencia'] : 0.90;
        $this->fator_k = isset($dados['fator_k']) && $dados['fator_k'] !== '' ? (float) $dados['fator_k'] : 1.15;
        
        if (isset($dados['data_atualizacao'])) {
            $this->data_atualizacao = htmlspecialchars(strip_tags($dados['data_atualizacao']));
        }
    }

    /**
     * Valida os campos obrigatórios e verifica se os valores numéricos são positivos.
     * Retorna booleano ou array de erros.
     */
    public function validar(): bool|array {
        $erros = [];

        if (empty($this->nome_configuracao)) {
            $erros[] = "O Nome da Configuração é obrigatório.";
        }
        if (empty($this->diametro_arame_mm) || $this->diametro_arame_mm <= 0) {
            $erros[] = "O Diâmetro do Arame deve ser maior que zero.";
        }
        if (empty($this->preco_arame_kg) || $this->preco_arame_kg < 0) {
            $erros[] = "O Preço do Arame é obrigatório e não pode ser negativo.";
        }
        if (empty($this->preco_gas_litro) || $this->preco_gas_litro < 0) {
            $erros[] = "O Preço do Gás é obrigatório e não pode ser negativo.";
        }
        if (empty($this->vaa_m_min) || $this->vaa_m_min <= 0) {
            $erros[] = "A Velocidade de Alimentação (VAA) deve ser maior que zero.";
        }
        if (empty($this->vazao_gas_l_min) || $this->vazao_gas_l_min <= 0) {
            $erros[] = "A Vazão do Gás deve ser maior que zero.";
        }
        if ($this->eficiencia <= 0 || $this->eficiencia > 1) {
            $erros[] = "A Eficiência deve ser um valor decimal entre 0.01 e 1.00 (ex: 0.90).";
        }
        if ($this->fator_k <= 0) {
            $erros[] = "O Fator K deve ser maior que zero.";
        }

        return empty($erros) ? true : $erros;
    }

    /**
     * Converte o objeto para Array Associativo (preparação para resposta JSON).
     * Retorna array.
     */
    public function paraArray(): array {
        return [
            "id" => $this->id,
            "nome_configuracao" => $this->nome_configuracao,
            "diametro_arame_mm" => $this->diametro_arame_mm,
            "preco_arame_kg" => $this->preco_arame_kg,
            "preco_gas_litro" => $this->preco_gas_litro,
            "vaa_m_min" => $this->vaa_m_min,
            "vazao_gas_l_min" => $this->vazao_gas_l_min,
            "eficiencia" => $this->eficiencia,
            "fator_k" => $this->fator_k,
            "data_atualizacao" => $this->data_atualizacao
        ];
    }
}
?>