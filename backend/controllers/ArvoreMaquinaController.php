<?php
// backend/controllers/ArvoreMaquinaController.php

require_once '../config/Database.php';
require_once '../services/MotorCalculoService.php';

class ArvoreMaquinaController {
    private $conn;
    private $motor;

    public function __construct() {
        $database = new Database();
        $this->conn = $database->getConnection();
        $this->motor = new MotorCalculoService();
    }

    public function getArvoreCompleta($id_maquina) {
        // Busca a Máquina
        $stmtMaq = $this->conn->prepare("SELECT * FROM maquinas WHERE id = ?");
        $stmtMaq->execute([$id_maquina]);
        $maquina = $stmtMaq->fetch(PDO::FETCH_ASSOC);

        if (!$maquina) return ["erro" => "Máquina não encontrada"];

        // Inicializa totalizadores da Máquina
        $totais_maquina = [
            'comprimento_linear_total_mm' => 0,
            'consumo_total_arame_kg' => 0,
            'consumo_total_gas_litros' => 0,
            'tempo_total_arco_minutos' => 0
        ];

        // Busca Conjuntos da Máquina
        $stmtConj = $this->conn->prepare("SELECT * FROM conjuntos WHERE id_maquina = ?");
        $stmtConj->execute([$id_maquina]);
        $conjuntos = $stmtConj->fetchAll(PDO::FETCH_ASSOC);

        $arvore_conjuntos = [];

        foreach ($conjuntos as $conjunto) {
            // Inicializa totalizadores do Conjunto
            $totais_conjunto = [
                'comprimento_linear_mm' => 0,
                'consumo_arame_kg' => 0,
                'consumo_gas_litros' => 0
            ];

            // Busca Soldas e Parâmetros Base do Conjunto
            $querySoldas = "SELECT s.*, p.diametro_arame_mm, p.vaa_m_min, p.vazao_gas_l_min 
                            FROM soldas_conjunto s 
                            INNER JOIN parametros_base p ON s.id_parametro = p.id 
                            WHERE s.id_conjunto = ?";
            $stmtSoldas = $this->conn->prepare($querySoldas);
            $stmtSoldas->execute([$conjunto['id']]);
            $soldas = $stmtSoldas->fetchAll(PDO::FETCH_ASSOC);

            $lista_soldas = [];

foreach ($soldas as $solda) {
                // Executa os cálculos para cada cordão individual chamando o método correto
                $calculos = $this->motor->calcularCustosEInsumos(
                    $solda['perna_mm'], 
                    $solda['comprimento_mm'], 
                    $solda['quantidade'], 
                    $solda['diametro_arame_mm'], 
                    $solda['vaa_m_min'], 
                    $solda['vazao_gas_l_min'],
                    $solda['eficiencia'],
                    $solda['preco_arame_kg'],
                    $solda['preco_gas_litro'],
                    $solda['fator_k'] ?? 1.15
                );

                $solda['resultados_calculados'] = $calculos;
                $lista_soldas[] = $solda;

                // Soma no totalizador do Conjunto
                $totais_conjunto['comprimento_linear_mm'] += $calculos['comprimento_efetivo_mm'];
                $totais_conjunto['consumo_arame_kg'] += $calculos['massa_arame_kg'];
                $totais_conjunto['consumo_gas_litros'] += $calculos['consumo_gas_litros'];

                // Soma no totalizador da Máquina
                $totais_maquina['comprimento_linear_total_mm'] += $calculos['comprimento_efetivo_mm'];
                $totais_maquina['consumo_total_arame_kg'] += $calculos['massa_arame_kg'];
                $totais_maquina['consumo_total_gas_litros'] += $calculos['consumo_gas_litros'];
                $totais_maquina['tempo_total_arco_minutos'] += $calculos['tempo_arco_minutos'];
            }

            $conjunto['totais_conjunto'] = $totais_conjunto;
            $conjunto['soldas'] = $lista_soldas;
            $arvore_conjuntos[] = $conjunto;
        }

        $maquina['totais_maquina'] = $totais_maquina;
        $maquina['conjuntos'] = $arvore_conjuntos;

        return $maquina;
    }
}
?>