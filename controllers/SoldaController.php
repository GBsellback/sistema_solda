<?php
// backend/controllers/SoldaController.php

require_once __DIR__ . '/../config/Database.php';

class SoldaController {
    // Declarando o tipo da propriedade (VS Code adora isso)
    private PDO $conn;

    public function __construct() {
        $database = new Database();
        $this->conn = $database->getConnection();
    }

    /**
     * Cria um novo apontamento de solda para um conjunto.
     */
    public function create(int $id_conjunto, int $id_parametro, string $identificacao, float $perna_mm, float $comprimento_mm, int $quantidade = 1): array {
        try {
            $query = "INSERT INTO soldas_conjunto 
                      (id_conjunto, id_parametro, identificacao, perna_mm, comprimento_mm, quantidade) 
                      VALUES (:id_conjunto, :id_parametro, :identificacao, :perna_mm, :comprimento_mm, :quantidade)";
            
            $stmt = $this->conn->prepare($query);

            // Usando bindValue com as variáveis já tipadas
            $stmt->bindValue(':id_conjunto', $id_conjunto, PDO::PARAM_INT);
            $stmt->bindValue(':id_parametro', $id_parametro, PDO::PARAM_INT);
            $stmt->bindValue(':identificacao', htmlspecialchars(strip_tags($identificacao)));
            $stmt->bindValue(':perna_mm', $perna_mm);
            $stmt->bindValue(':comprimento_mm', $comprimento_mm);
            $stmt->bindValue(':quantidade', $quantidade, PDO::PARAM_INT);

            if($stmt->execute()) {
                return ["status" => "sucesso", "mensagem" => "Cordão de solda cadastrado com sucesso.", "id" => $this->conn->lastInsertId()];
            }
            return ["status" => "erro", "mensagem" => "Falha ao cadastrar o cordão de solda."];
            
        } catch(PDOException $e) {
            return ["status" => "erro", "mensagem" => "Erro no banco de dados: " . $e->getMessage()];
        }
    }

    /**
     * Lista todos os cordões de solda de um conjunto específico.
     */
    public function getAllByConjunto(int $id_conjunto): array {
        try {
            $query = "SELECT s.id, s.id_conjunto, s.id_parametro, s.identificacao, s.perna_mm, 
                             s.comprimento_mm, s.quantidade, p.nome_configuracao 
                      FROM soldas_conjunto s
                      LEFT JOIN parametros_base p ON s.id_parametro = p.id
                      WHERE s.id_conjunto = :id_conjunto";
            
            $stmt = $this->conn->prepare($query);
            $stmt->bindValue(':id_conjunto', $id_conjunto, PDO::PARAM_INT);
            $stmt->execute();

            return $stmt->fetchAll(PDO::FETCH_ASSOC);
            
        } catch(PDOException $e) {
            return ["status" => "erro", "mensagem" => "Erro ao buscar cordões de solda: " . $e->getMessage()];
        }
    }

    /**
     * Busca os dados de um cordão de solda específico pelo seu ID.
     */
    public function getById(int $id): array {
        try {
            $query = "SELECT * FROM soldas_conjunto WHERE id = :id LIMIT 1";
            
            $stmt = $this->conn->prepare($query);
            $stmt->bindValue(':id', $id, PDO::PARAM_INT);
            $stmt->execute();

            $resultado = $stmt->fetch(PDO::FETCH_ASSOC);
            return $resultado ?: [];
            
        } catch(PDOException $e) {
            return ["status" => "erro", "mensagem" => "Erro ao buscar o cordão de solda: " . $e->getMessage()];
        }
    }

    /**
     * Atualiza os dados de um apontamento de solda.
     */
    public function update(int $id, int $id_parametro, string $identificacao, float $perna_mm, float $comprimento_mm, int $quantidade): array {
        try {
            $query = "UPDATE soldas_conjunto 
                      SET id_parametro = :id_parametro, 
                          identificacao = :identificacao, 
                          perna_mm = :perna_mm, 
                          comprimento_mm = :comprimento_mm, 
                          quantidade = :quantidade 
                      WHERE id = :id";
            
            $stmt = $this->conn->prepare($query);

            $stmt->bindValue(':id_parametro', $id_parametro, PDO::PARAM_INT);
            $stmt->bindValue(':identificacao', htmlspecialchars(strip_tags($identificacao)));
            $stmt->bindValue(':perna_mm', $perna_mm);
            $stmt->bindValue(':comprimento_mm', $comprimento_mm);
            $stmt->bindValue(':quantidade', $quantidade, PDO::PARAM_INT);
            $stmt->bindValue(':id', $id, PDO::PARAM_INT);

            if($stmt->execute()) {
                return ["status" => "sucesso", "mensagem" => "Apontamento atualizado com sucesso."];
            }
            return ["status" => "erro", "mensagem" => "Nenhuma alteração realizada."];
            
        } catch(PDOException $e) {
            return ["status" => "erro", "mensagem" => "Erro ao atualizar apontamento: " . $e->getMessage()];
        }
    }

    /**
     * Deleta um cordão de solda.
     */
    public function delete(int $id): array {
        try {
            $query = "DELETE FROM soldas_conjunto WHERE id = :id";
            $stmt = $this->conn->prepare($query);
            $stmt->bindValue(':id', $id, PDO::PARAM_INT);

            if($stmt->execute()) {
                return ["status" => "sucesso", "mensagem" => "Cordão de solda excluído com sucesso."];
            }
            return ["status" => "erro", "mensagem" => "Falha ao excluir cordão de solda."];
            
        } catch(PDOException $e) {
            return ["status" => "erro", "mensagem" => "Erro ao deletar cordão de solda: " . $e->getMessage()];
        }
    }
}
?>