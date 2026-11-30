<?php
// backend/services/MotorCalculoService.php

class MotorCalculoService {
    
    // Densidade do aço carbono sólido (ER70S-6) padrão (g/mm³)
    // Nota: Se usar arame tubular (FCAW), a densidade cai para aprox. 0.00720 devido ao fluxo
    private float $densidade_aco = 0.00785; 

    /**
     * Calcula custos, insumos e valida a viabilidade operacional da solda de filete conforme AWS D1.1.
     */
    public function calcularCustosEInsumos(
        float $perna_mm, 
        float $comprimento_mm, 
        int $quantidade, 
        float $diametro_arame, 
        float $vaa_m_min, 
        float $vazao_gas_l_min, 
        float $eficiencia = 0.90, 
        float $preco_arame_kg = 0.0, 
        float $preco_gas_litro = 0.0,
        float $fator_k = 1.15, // Reforço geométrico do cordão + perdas por folga (gap)
        bool $is_robotizado = false, 
        float $espessura_chapa_mm = 0.0 
    ): array {
        
        $alertas = [];

        // ==========================================
        // 1. VALIDAÇÕES NORMATIVAS (AWS D1.1 - Tabela 5.8 / Antiga 7.1)
        // ==========================================
        
        if ($espessura_chapa_mm > 0) {
            // Perna mínima exigida pela AWS para evitar trincas por resfriamento rápido
            $perna_minima_norma = 3.0;
            if ($espessura_chapa_mm > 6.0 && $espessura_chapa_mm <= 12.0) $perna_minima_norma = 5.0;
            if ($espessura_chapa_mm > 12.0 && $espessura_chapa_mm <= 20.0) $perna_minima_norma = 6.0;
            if ($espessura_chapa_mm > 20.0) $perna_minima_norma = 8.0;

            if ($perna_mm < $perna_minima_norma) {
                $alertas[] = "CRÍTICO AWS D1.1 (Tab 5.8): Perna de {$perna_mm}mm é menor que o mínimo exigido ({$perna_minima_norma}mm) para chapa de {$espessura_chapa_mm}mm. Risco severo de trinca na raiz.";
            }

            // Alerta de Sobredimensionamento (Desperdício)
            // A AWS estipula que a perna não precisa exceder a espessura da chapa mais fina
            if ($perna_mm > $espessura_chapa_mm) {
                $alertas[] = "Engenharia de Custos: A perna ({$perna_mm}mm) é maior que a chapa ({$espessura_chapa_mm}mm). Isto gera desperdício de consumível sem ganho estrutural, salvo especificação do projetista.";
            }
        }

        // AWS D1.1 - Tabela 3.7 (Limites para WPS Pré-Qualificada)
        // Posição Plana (1F) permite até 10mm. Posição Horizontal (2F) limita a 8mm por passe.
        // Assumimos 8.0mm como teto seguro de engenharia para solda manual.
        $limite_passe_unico_mm = $is_robotizado ? 10.0 : 6.0;
        
        $numero_passes = 1;
        if ($perna_mm > $limite_passe_unico_mm) {
            // A área transversal de um triângulo cresce ao quadrado em relação à perna.
            $numero_passes = (int) ceil(pow($perna_mm / $limite_passe_unico_mm, 2));
        }

        // Fator K Dinâmico: A cada passe adicional, a sobreposição gera maior convexidade (perda volumétrica geométrica).
        $fator_k_ajustado = $fator_k + (($numero_passes - 1) * 0.03);

        // ==========================================
        // 2. CÁLCULOS GEOMÉTRICOS E VOLUMÉTRICOS
        // ==========================================
        
        // Área nominal de um triângulo retângulo isósceles (Filete perfeito)
        $area_solda_nominal = pow($perna_mm, 2) / 2;
        $comprimento_efetivo = $comprimento_mm * $quantidade;
        
        // Volume teórico que preenche a junta + sobrespessura e preenchimento de frestas
        $volume_junta_real = ($area_solda_nominal * $comprimento_efetivo) * $fator_k_ajustado;

        // Massa total comprada (Considera que 10% a 15% do arame vira respingo/fumaça no processo MIG/MAG)
        $massa_arame_kg = ($volume_junta_real * $this->densidade_aco) / (1000 * $eficiencia);
        $custo_arame = $massa_arame_kg * $preco_arame_kg;

        // ==========================================
        // 3. DINÂMICA DE ALIMENTAÇÃO E VELOCIDADE
        // ==========================================
        
        $area_arame = pi() * pow(($diametro_arame / 2), 2);
        
        // Volume de aço que sai do bico de contato por minuto (mm³/min)
        $taxa_alimentacao_volumetrica = $area_arame * ($vaa_m_min * 1000); 
        
        // Volume de aço que EFETIVAMENTE vira cordão (mm³/min)
        $taxa_deposicao_efetiva = $taxa_alimentacao_volumetrica * $eficiencia;

        // Tempo de Arco = Volume Efetivo Necessário / Taxa de Deposição Efetiva
        $tempo_arco_minutos = $volume_junta_real / $taxa_deposicao_efetiva;

        // Velocidade de Soldagem (Travel Speed)
        // Dividimos a área total pelo número de passes para ter a seção de 1 passe.
        $area_por_passe_nominal = ($area_solda_nominal * $fator_k_ajustado) / $numero_passes;
        $velocidade_soldagem_mm_min = $taxa_deposicao_efetiva / $area_por_passe_nominal;

        // Consumo de Gás
        $consumo_gas_litros = $tempo_arco_minutos * $vazao_gas_l_min;
        $custo_gas = $consumo_gas_litros * $preco_gas_litro;

        // ==========================================
        // 4. ALERTAS OPERACIONAIS E HEAT INPUT
        // ==========================================
        
        if ($numero_passes > 1) {
            $alertas[] = "AWS D1.1 (Tab 3.7): Perna ({$perna_mm}mm) excede o limite de passe único seguro ({$limite_passe_unico_mm}mm). Dimensionado automaticamente para {$numero_passes} passes.";
        }
        
        // Limites Físicos de Velocidade (Travel Speed)
        if ($is_robotizado) {
            if ($velocidade_soldagem_mm_min > 1200) {
                $alertas[] = "Alerta Automação: Velocidade calculada (" . round($velocidade_soldagem_mm_min/10, 1) . " cm/min) gera risco severo de 'humping' (descontinuidade do cordão). Reduza a VAA.";
            }
        } else {
            // Limite prático máximo para um ser humano guiando a tocha mantendo fusão de raiz
            if ($velocidade_soldagem_mm_min > 400) {
                $alertas[] = "Alerta Ergonômico: Velocidade de " . round($velocidade_soldagem_mm_min/10, 1) . " cm/min é humanamente inviável manter com precisão. O soldador deixará falta de fusão. Reduza a VAA no sistema.";
            }
        }

        // Monitoramento Indireto de Aporte Térmico (Heat Input)
        if ($velocidade_soldagem_mm_min < 150) {
            $alertas[] = "Alerta Metalúrgico: Velocidade muito baixa (< 15 cm/min). Risco de alto Aporte Térmico (Heat Input), causando perda de tenacidade, distorção ou perfuração da chapa.";
        }

        return [
            'comprimento_efetivo_mm'     => round($comprimento_efetivo, 2),
            'area_solda_mm2'             => round($area_solda_nominal, 2),
            'volume_junta_mm3'           => round($volume_junta_real, 2),
            'massa_arame_kg'             => round($massa_arame_kg, 4),
            'consumo_gas_litros'         => round($consumo_gas_litros, 2),
            'tempo_arco_minutos'         => round($tempo_arco_minutos, 2),
            'velocidade_soldagem_mm_min' => round($velocidade_soldagem_mm_min, 2),
            'velocidade_soldagem_cm_min' => round(($velocidade_soldagem_mm_min / 10), 2), 
            'numero_passes'              => $numero_passes,
            'custo_arame_brl'            => round($custo_arame, 2),
            'custo_gas_brl'              => round($custo_gas, 2),
            'custo_total_junta_brl'      => round($custo_arame + $custo_gas, 2),
            'alertas_engenharia'         => $alertas
        ];
    }
}
?>