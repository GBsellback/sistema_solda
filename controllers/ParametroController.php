<?php
// backend/controllers/ParametroController.php

require_once __DIR__ . '/../config/Database.php';

class ParametroController {
    // Tipagem da conexão
    private PDO $conn;

    public function __construct() {
        $database = new Database();
        $this->conn = $database->getConnection();
    }

    /**
     * Cria uma nova configuração de parâmetros base.
     * Tipado com string, float e retorno array
     */
    public function create(string $nome_configuracao, float $diametro_arame_mm, float $preco_arame_kg, float $preco_gas_litro, float $vaa_m_min, float $vazao_gas_l_min, float $eficiencia = 0.90, float $fator_k = 1.15): array {
        try {
            $query = "INSERT INTO parametros_base 
                      (nome_configuracao, diametro_arame_mm, preco_arame_kg, preco_gas_litro, vaa_m_min, vazao_gas_l_min, eficiencia, fator_k) 
                      VALUES (:nome_configuracao, :diametro_arame_mm, :preco_arame_kg, :preco_gas_litro, :vaa_m_min, :vazao_gas_l_min, :eficiencia, :fator_k)";
            
            $stmt = $this->conn->prepare($query);

            // Usando bindValue para aceitar a função de limpeza
            $stmt->bindValue(':nome_configuracao', htmlspecialchars(strip_tags($nome_configuracao)));
            $stmt->bindValue(':diametro_arame_mm', $diametro_arame_mm);
            $stmt->bindValue(':preco_arame_kg', $preco_arame_kg);
            $stmt->bindValue(':preco_gas_litro', $preco_gas_litro);
            $stmt->bindValue(':vaa_m_min', $vaa_m_min);
            $stmt->bindValue(':vazao_gas_l_min', $vazao_gas_l_min);
            $stmt->bindValue(':eficiencia', $eficiencia);
            $stmt->bindValue(':fator_k', $fator_k);

            if($stmt->execute()) {
                return ["status" => "sucesso", "mensagem" => "Parâmetros cadastrados com sucesso.", "id" => $this->conn->lastInsertId()];
            }
            return ["status" => "erro", "mensagem" => "Falha ao cadastrar parâmetros."];
            
        } catch(PDOException $e) {
            return ["status" => "erro", "mensagem" => "Erro no banco de dados: " . $e->getMessage()];
        }
    }

 public function getAll(): array {
        try {
            // Ordena extraindo os números de dentro do texto (ex: 10mm, 8mm, 6mm, 5mm, 3mm) em ordem decrescente (DESC)
            $query = "SELECT id, nome_configuracao, diametro_arame_mm, preco_arame_kg, preco_gas_litro, 
                             vaa_m_min, vazao_gas_l_min, eficiencia, fator_k, data_atualizacao 
                      FROM parametros_base 
                      ORDER BY CAST(REGEXP_REPLACE(nome_configuracao, '[^0-9]', '') AS UNSIGNED) DESC";
            
            $stmt = $this->conn->prepare($query);
            $stmt->execute();

            return $stmt->fetchAll(PDO::FETCH_ASSOC);
            
        } catch(PDOException $e) {
            // Fallback caso a versão do MySQL/MariaDB seja mais antiga e não suporte REGEXP_REPLACE
            try {
                $queryFB = "SELECT id, nome_configuracao, diametro_arame_mm, preco_arame_kg, preco_gas_litro, 
                                   vaa_m_min, vazao_gas_l_min, eficiencia, fator_k, data_atualizacao 
                            FROM parametros_base 
                            ORDER BY id DESC";
                $stmtFB = $this->conn->prepare($queryFB);
                $stmtFB->execute();
                return $stmtFB->fetchAll(PDO::FETCH_ASSOC);
            } catch(PDOException $ex) {
                return ["status" => "erro", "mensagem" => "Erro ao buscar parâmetros: " . $ex->getMessage()];
            }
        }
    }

    /**
     * Busca uma parametrização específica pelo seu ID.
     */
    public function getById(int $id): array {
        try {
            $query = "SELECT * FROM parametros_base WHERE id = :id LIMIT 1";
            
            $stmt = $this->conn->prepare($query);
            $stmt->bindValue(':id', $id, PDO::PARAM_INT);
            $stmt->execute();

            $resultado = $stmt->fetch(PDO::FETCH_ASSOC);
            return $resultado ?: [];
            
        } catch(PDOException $e) {
            return ["status" => "erro", "mensagem" => "Erro ao buscar o parâmetro: " . $e->getMessage()];
        }
    }

    /**
     * Atualiza uma configuração existente.
     */
    public function update(int $id, string $nome_configuracao, float $diametro_arame_mm, float $preco_arame_kg, float $preco_gas_litro, float $vaa_m_min, float $vazao_gas_l_min, float $eficiencia, float $fator_k): array {
        try {
            $query = "UPDATE parametros_base 
                      SET nome_configuracao = :nome_configuracao, 
                          diametro_arame_mm = :diametro_arame_mm, 
                          preco_arame_kg = :preco_arame_kg, 
                          preco_gas_litro = :preco_gas_litro, 
                          vaa_m_min = :vaa_m_min, 
                          vazao_gas_l_min = :vazao_gas_l_min, 
                          eficiencia = :eficiencia,
                          fator_k = :fator_k
                      WHERE id = :id";
            
            $stmt = $this->conn->prepare($query);

            $stmt->bindValue(':nome_configuracao', htmlspecialchars(strip_tags($nome_configuracao)));
            $stmt->bindValue(':diametro_arame_mm', $diametro_arame_mm);
            $stmt->bindValue(':preco_arame_kg', $preco_arame_kg);
            $stmt->bindValue(':preco_gas_litro', $preco_gas_litro);
            $stmt->bindValue(':vaa_m_min', $vaa_m_min);
            $stmt->bindValue(':vazao_gas_l_min', $vazao_gas_l_min);
            $stmt->bindValue(':eficiencia', $eficiencia);
            $stmt->bindValue(':fator_k', $fator_k);
            $stmt->bindValue(':id', $id, PDO::PARAM_INT);

            if($stmt->execute()) {
                return ["status" => "sucesso", "mensagem" => "Parâmetros atualizados com sucesso."];
            }
            return ["status" => "erro", "mensagem" => "Nenhuma alteração realizada ou erro ao atualizar."];
            
        } catch(PDOException $e) {
            return ["status" => "erro", "mensagem" => "Erro ao atualizar parâmetro: " . $e->getMessage()];
        }
    }

    /**
     * Deleta um parâmetro base.
     */
    public function delete(int $id): array {
        try {
            $query = "DELETE FROM parametros_base WHERE id = :id";
            $stmt = $this->conn->prepare($query);
            $stmt->bindValue(':id', $id, PDO::PARAM_INT);

            if($stmt->execute()) {
                return ["status" => "sucesso", "mensagem" => "Parâmetro excluído com sucesso."];
            }
            return ["status" => "erro", "mensagem" => "Falha ao excluir parâmetro."];
            
        } catch(PDOException $e) {
            // Tratamento específico de chave estrangeira
            if($e->getCode() == 23000) {
                return ["status" => "erro", "mensagem" => "Este parâmetro não pode ser excluído pois existem soldas vinculadas a ele."];
            }
            return ["status" => "erro", "mensagem" => "Erro ao deletar parâmetro: " . $e->getMessage()];
        }
    }
}
?>