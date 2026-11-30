<?php
// backend/controllers/MaquinaController.php
require_once __DIR__ . '/../config/Database.php';

class MaquinaController {
    // Declarando o tipo da propriedade
    private PDO $conn;

    public function __construct() {
        $database = new Database();
        $this->conn = $database->getConnection();
    }

    // Tipando os parâmetros de entrada (string) e o retorno da função (array)
    public function create(string $codigo_maquina, string $descricao): array {
        try {
            $query = "INSERT INTO maquinas (codigo_maquina, descricao) VALUES (:codigo_maquina, :descricao)";
            $stmt = $this->conn->prepare($query);
            
            $stmt->bindValue(':codigo_maquina', htmlspecialchars(strip_tags($codigo_maquina)));
            $stmt->bindValue(':descricao', htmlspecialchars(strip_tags($descricao)));
            
            if($stmt->execute()) return ["status" => "sucesso", "mensagem" => "Máquina cadastrada com sucesso.", "id" => $this->conn->lastInsertId()];
            return ["status" => "erro", "mensagem" => "Falha ao cadastrar a máquina."];
        } catch(PDOException $e) { return ["status" => "erro", "mensagem" => "Erro no banco de dados: " . $e->getMessage()]; }
    }

    // Tipando o retorno da função (array)
    public function getAll(): array {
        try {
            $query = "SELECT * FROM maquinas ORDER BY data_cadastro DESC";
            $stmt = $this->conn->prepare($query);
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch(PDOException $e) { return ["status" => "erro", "mensagem" => "Erro ao buscar máquinas: " . $e->getMessage()]; }
    }

    // Tipando os parâmetros (int, string, string) e o retorno (array)
    public function update(int $id, string $codigo_maquina, string $descricao): array {
        try {
            $query = "UPDATE maquinas SET codigo_maquina = :codigo_maquina, descricao = :descricao WHERE id = :id";
            $stmt = $this->conn->prepare($query);
            
            $stmt->bindValue(':codigo_maquina', htmlspecialchars(strip_tags($codigo_maquina)));
            $stmt->bindValue(':descricao', htmlspecialchars(strip_tags($descricao)));
            $stmt->bindValue(':id', $id, PDO::PARAM_INT);

            if($stmt->execute()) return ["status" => "sucesso", "mensagem" => "Máquina atualizada com sucesso."];
            return ["status" => "erro", "mensagem" => "Nenhuma alteração realizada."];
        } catch(PDOException $e) { return ["status" => "erro", "mensagem" => "Erro ao atualizar máquina: " . $e->getMessage()]; }
    }

    // Tipando o parâmetro (int) e o retorno (array)
    public function delete(int $id): array {
        try {
            $query = "DELETE FROM maquinas WHERE id = :id";
            $stmt = $this->conn->prepare($query);
            
            // Padronizado para bindValue
            $stmt->bindValue(':id', $id, PDO::PARAM_INT);
            
            if($stmt->execute()) return ["status" => "sucesso", "mensagem" => "Máquina excluída com sucesso."];
            return ["status" => "erro", "mensagem" => "Falha ao excluir."];
        } catch(PDOException $e) { return ["status" => "erro", "mensagem" => "Erro ao deletar máquina: " . $e->getMessage()]; }
    }
}
?>