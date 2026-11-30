<?php
// config/Database.php
class Database {
    // Tipando as credenciais como string
    private string $host = "127.0.0.1";
    private string $db_name = "sistema_solda";
    private string $username = "root";
    private string $password = "";
    
    // Tipando a conexão como PDO (podendo ser nula inicialmente)
    public ?PDO $conn = null;

    // Tipando o retorno da função
    public function getConnection(): ?PDO {
        $this->conn = null;
        try {
            $this->conn = new PDO("mysql:host=" . $this->host . ";dbname=" . $this->db_name . ";charset=utf8mb4", $this->username, $this->password);
            $this->conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        } catch(PDOException $exception) {
            // Retornar JSON no erro, não string solta
            echo json_encode(["erro" => "Erro na conexão: " . $exception->getMessage()]);
            exit;
        }
        return $this->conn;
    }
}
?>