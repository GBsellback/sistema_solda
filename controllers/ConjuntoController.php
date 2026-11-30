<?php
// backend/controllers/ConjuntoController.php

require_once __DIR__ . '/../config/Database.php';

class ConjuntoController {
    // Tipagem da conexão
    private PDO $conn;

    public function __construct() {
        $database = new Database();
        $this->conn = $database->getConnection();
    }

    /**
     * Cria um novo conjunto associado a uma máquina.
     */
    public function create(int $id_maquina, string $codigo_conjunto, string $descricao, ?string $imagem = null, int $quantidade = 1): array {
        try {
            $query = "INSERT INTO conjuntos (id_maquina, codigo_conjunto, descricao, imagem, quantidade) 
                      VALUES (:id_maquina, :codigo_conjunto, :descricao, :imagem, :quantidade)";
            
            $stmt = $this->conn->prepare($query);
            
            $stmt->bindValue(':id_maquina', $id_maquina, PDO::PARAM_INT);
            $stmt->bindValue(':codigo_conjunto', htmlspecialchars(strip_tags($codigo_conjunto)));
            $stmt->bindValue(':descricao', htmlspecialchars(strip_tags($descricao)));
            $stmt->bindValue(':imagem', $imagem);
            $stmt->bindValue(':quantidade', $quantidade, PDO::PARAM_INT);

            if($stmt->execute()) {
                return ["status" => "sucesso", "mensagem" => "Conjunto cadastrado com sucesso.", "id" => $this->conn->lastInsertId()];
            }
            return ["status" => "erro", "mensagem" => "Falha ao cadastrar conjunto."];
            
        } catch(PDOException $e) {
            return ["status" => "erro", "mensagem" => "Erro no banco de dados: " . $e->getMessage()];
        }
    }

    /**
     * Lista todos os conjuntos pertencentes a uma máquina específica.
     */
    public function getAllByMaquina(int $id_maquina): array {
        try {
            $query = "SELECT id, id_maquina, codigo_conjunto, descricao, imagem, quantidade 
                      FROM conjuntos 
                      WHERE id_maquina = :id_maquina";
            
            $stmt = $this->conn->prepare($query);
            $stmt->bindValue(':id_maquina', $id_maquina, PDO::PARAM_INT);
            $stmt->execute();

            return $stmt->fetchAll(PDO::FETCH_ASSOC);
            
        } catch(PDOException $e) {
            return ["status" => "erro", "mensagem" => "Erro ao buscar conjuntos: " . $e->getMessage()];
        }
    }

    /**
     * Busca os dados de um conjunto específico pelo seu ID.
     */
    public function getById(int $id): array {
        try {
            $query = "SELECT id, id_maquina, codigo_conjunto, descricao, imagem, quantidade 
                      FROM conjuntos 
                      WHERE id = :id LIMIT 1";
            
            $stmt = $this->conn->prepare($query);
            $stmt->bindValue(':id', $id, PDO::PARAM_INT);
            $stmt->execute();

            $resultado = $stmt->fetch(PDO::FETCH_ASSOC);
            return $resultado ?: [];
            
        } catch(PDOException $e) {
            return ["status" => "erro", "mensagem" => "Erro ao buscar o conjunto: " . $e->getMessage()];
        }
    }

    /**
     * Atualiza os dados de um conjunto existente.
     */
    public function update(int $id, string $codigo_conjunto, string $descricao, ?string $imagem = null, int $quantidade = 1): array {
        try {
            $query = "UPDATE conjuntos 
                      SET codigo_conjunto = :codigo_conjunto, 
                          descricao = :descricao, 
                          imagem = :imagem,
                          quantidade = :quantidade
                      WHERE id = :id";
            
            $stmt = $this->conn->prepare($query);

            $stmt->bindValue(':codigo_conjunto', htmlspecialchars(strip_tags($codigo_conjunto)));
            $stmt->bindValue(':descricao', htmlspecialchars(strip_tags($descricao)));
            $stmt->bindValue(':imagem', $imagem);
            $stmt->bindValue(':quantidade', $quantidade, PDO::PARAM_INT);
            $stmt->bindValue(':id', $id, PDO::PARAM_INT);

            if($stmt->execute()) {
                return ["status" => "sucesso", "mensagem" => "Conjunto atualizado com sucesso."];
            }
            return ["status" => "erro", "mensagem" => "Nenhuma alteração realizada."];
            
        } catch(PDOException $e) {
            return ["status" => "erro", "mensagem" => "Erro ao atualizar conjunto: " . $e->getMessage()];
        }
    }

    /**
     * Duplica um conjunto e TODOS os seus cordões de solda.
     */
    public function duplicate($id) {
        try {
            $this->conn->beginTransaction();

            // 1. Pega os dados do conjunto original
            $stmt = $this->conn->prepare("SELECT * FROM conjuntos WHERE id = ?");
            $stmt->execute([$id]);
            $original = $stmt->fetch(PDO::FETCH_ASSOC);

            if (!$original) {
                $this->conn->rollBack();
                return ["status" => "erro", "mensagem" => "Conjunto não encontrado."];
            }

            // 2. Insere o novo conjunto adicionando "(Cópia)" no código e copiando a IMAGEM e a QUANTIDADE
            $novo_codigo = $original['codigo_conjunto'] . " (Cópia)";
            $qtd_original = isset($original['quantidade']) ? (int)$original['quantidade'] : 1;
            
            $stmtInsert = $this->conn->prepare("INSERT INTO conjuntos (id_maquina, codigo_conjunto, descricao, imagem, quantidade) VALUES (?, ?, ?, ?, ?)");
            $stmtInsert->execute([$original['id_maquina'], $novo_codigo, $original['descricao'], $original['imagem'], $qtd_original]);
            $novo_id = $this->conn->lastInsertId();

            // 3. Busca e clona as soldas do conjunto original
            $stmtSoldas = $this->conn->prepare("SELECT * FROM soldas_conjunto WHERE id_conjunto = ?");
            $stmtSoldas->execute([$id]);
            $soldas = $stmtSoldas->fetchAll(PDO::FETCH_ASSOC);

            if (count($soldas) > 0) {
                $queryNovaSolda = "INSERT INTO soldas_conjunto (id_conjunto, id_parametro, identificacao, perna_mm, comprimento_mm, quantidade) VALUES (?, ?, ?, ?, ?, ?)";
                $stmtInsertSolda = $this->conn->prepare($queryNovaSolda);
                
                foreach ($soldas as $solda) {
                    $stmtInsertSolda->execute([
                        $novo_id,
                        $solda['id_parametro'],
                        $solda['identificacao'],
                        $solda['perna_mm'],
                        $solda['comprimento_mm'],
                        $solda['quantidade']
                    ]);
                }
            }

            $this->conn->commit();
            return ["status" => "sucesso", "mensagem" => "Subconjunto e soldas duplicados com sucesso!", "id" => $novo_id];
            
        } catch(PDOException $e) {
            $this->conn->rollBack();
            return ["status" => "erro", "mensagem" => "Erro ao duplicar: " . $e->getMessage()];
        }
    }

    /**
     * Deleta um conjunto.
     */
    public function delete(int $id): array {
        try {
            $query = "DELETE FROM conjuntos WHERE id = :id";
            $stmt = $this->conn->prepare($query);
            $stmt->bindValue(':id', $id, PDO::PARAM_INT);

            if($stmt->execute()) {
                return ["status" => "sucesso", "mensagem" => "Conjunto excluído com sucesso."];
            }
            return ["status" => "erro", "mensagem" => "Falha ao excluir conjunto."];
            
        } catch(PDOException $e) {
            return ["status" => "erro", "mensagem" => "Erro ao deletar conjunto: " . $e->getMessage()];
        }
    }
}
?>