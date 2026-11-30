<?php
// backend/controllers/ArvoreMaquinaController.php

require_once __DIR__ . '/../config/Database.php';
require_once __DIR__ . '/../services/MotorCalculoService.php';

class ArvoreMaquinaController {
    private PDO $conn;
    private MotorCalculoService $motor;

    public function __construct() {
        $database = new Database();
        $this->conn = $database->getConnection();
        $this->motor = new MotorCalculoService();
    }

    public function getArvoreCompleta(int $id_maquina): array {
        try {
            $stmtMaq = $this->conn->prepare("SELECT * FROM maquinas WHERE id = ?");
            $stmtMaq->execute([$id_maquina]);
            $maquina = $stmtMaq->fetch(PDO::FETCH_ASSOC);

            if (!$maquina) return ["erro" => "Máquina não encontrada"];

            $totais_maquina = [
                'comprimento_linear_total_mm' => 0,
                'consumo_total_arame_kg' => 0,
                'consumo_total_gas_litros' => 0,
                'tempo_total_arco_minutos' => 0,
                'custo_total_arame_brl' => 0, 
                'custo_total_gas_brl' => 0   
            ];

            $stmtConj = $this->conn->prepare("SELECT * FROM conjuntos WHERE id_maquina = ?");
            $stmtConj->execute([$id_maquina]);
            $conjuntos = $stmtConj->fetchAll(PDO::FETCH_ASSOC);

            $arvore_conjuntos = [];

            foreach ($conjuntos as $conjunto) {
                // Captura a quantidade do conjunto (Fallback para 1 se não existir)
                $qtd_conjunto = isset($conjunto['quantidade']) ? max(1, (int)$conjunto['quantidade']) : 1;

                $totais_conjunto = [
                    'comprimento_linear_mm' => 0,
                    'consumo_arame_kg' => 0,
                    'consumo_gas_litros' => 0
                ];

                $querySoldas = "SELECT s.*, p.diametro_arame_mm, p.vaa_m_min, p.vazao_gas_l_min, 
                                       p.eficiencia, p.preco_arame_kg, p.preco_gas_litro, p.fator_k
                                FROM soldas_conjunto s 
                                INNER JOIN parametros_base p ON s.id_parametro = p.id 
                                WHERE s.id_conjunto = ?";
                $stmtSoldas = $this->conn->prepare($querySoldas);
                $stmtSoldas->execute([$conjunto['id']]);
                $soldas = $stmtSoldas->fetchAll(PDO::FETCH_ASSOC);

                $lista_soldas = [];

                foreach ($soldas as $solda) {
                    $calculos = $this->motor->calcularCustosEInsumos(
                        (float)$solda['perna_mm'], 
                        (float)$solda['comprimento_mm'], 
                        (int)$solda['quantidade'], 
                        (float)$solda['diametro_arame_mm'], 
                        (float)$solda['vaa_m_min'], 
                        (float)$solda['vazao_gas_l_min'],
                        (float)$solda['eficiencia'],
                        (float)$solda['preco_arame_kg'],
                        (float)$solda['preco_gas_litro'],
                        (float)($solda['fator_k'] ?? 1.15)
                    );

                    $solda['resultados_calculados'] = $calculos;
                    $lista_soldas[] = $solda;

                    // Totais da Unidade (Mostra o custo de 1 único conjunto na interface)
                    $totais_conjunto['comprimento_linear_mm'] += $calculos['comprimento_efetivo_mm'];
                    $totais_conjunto['consumo_arame_kg'] += $calculos['massa_arame_kg'];
                    $totais_conjunto['consumo_gas_litros'] += $calculos['consumo_gas_litros'];

                    // Totais Globais da Máquina (Multiplica pela quantidade de vezes que a peça repete)
                    $totais_maquina['comprimento_linear_total_mm'] += ($calculos['comprimento_efetivo_mm'] * $qtd_conjunto);
                    $totais_maquina['consumo_total_arame_kg'] += ($calculos['massa_arame_kg'] * $qtd_conjunto);
                    $totais_maquina['consumo_total_gas_litros'] += ($calculos['consumo_gas_litros'] * $qtd_conjunto);
                    $totais_maquina['tempo_total_arco_minutos'] += ($calculos['tempo_arco_minutos'] * $qtd_conjunto);
                    $totais_maquina['custo_total_arame_brl'] += ($calculos['custo_arame_brl'] * $qtd_conjunto);
                    $totais_maquina['custo_total_gas_brl'] += ($calculos['custo_gas_brl'] * $qtd_conjunto);
                }

                $conjunto['totais_conjunto'] = $totais_conjunto;
                $conjunto['soldas'] = $lista_soldas;
                $arvore_conjuntos[] = $conjunto;
            }

            $maquina['totais_maquina'] = $totais_maquina;
            $maquina['conjuntos'] = $arvore_conjuntos;

            return $maquina;
            
        } catch (\Throwable $e) {
            return ["erro" => "Falha no motor de engenharia: " . $e->getMessage() . " (Linha " . $e->getLine() . ")"];
        }
    }
}
?>