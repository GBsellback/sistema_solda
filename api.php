<?php
// sistema_solda_agross/api.php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: OPTIONS, GET, POST, PUT, DELETE");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");

// Como estamos na raiz, chamamos as pastas diretamente sem o ../
require_once 'controllers/ArvoreMaquinaController.php';
require_once 'controllers/ConjuntoController.php';
require_once 'controllers/ParametroController.php';
require_once 'controllers/SoldaController.php';
require_once 'controllers/MaquinaController.php';

$requestMethod = $_SERVER["REQUEST_METHOD"];
$route = isset($_GET['route']) ? $_GET['route'] : '';
$uri = explode('/', rtrim($route, '/'));
$endpoint = $uri[0] ?? null;
$id = isset($uri[1]) ? (int)$uri[1] : null;
$inputData = json_decode(file_get_contents("php://input"), true);

switch ($endpoint) {
    case 'arvore':
        if ($requestMethod === 'GET' && $id) {
            $controller = new ArvoreMaquinaController();
            echo json_encode($controller->getArvoreCompleta($id));
        }
        break;
        
    case 'maquinas':
        $controller = new MaquinaController();
        if ($requestMethod === 'GET') echo json_encode($controller->getAll());
        if ($requestMethod === 'POST') echo json_encode($controller->create($inputData['codigo_maquina'], $inputData['descricao']));
        if ($requestMethod === 'PUT') echo json_encode($controller->update($id, $inputData['codigo_maquina'], $inputData['descricao']));
        if ($requestMethod === 'DELETE') echo json_encode($controller->delete($id));
        break;
        
    case 'conjuntos':
        $controller = new ConjuntoController();
        if ($requestMethod === 'POST') {
            // Verifica se a rota solicitada é a de duplicação
            if (isset($uri[1]) && $uri[1] === 'duplicar' && isset($uri[2])) {
                echo json_encode($controller->duplicate((int)$uri[2]));
            } else {
                // Passando a imagem e a QUANTIDADE na criação
                echo json_encode($controller->create($inputData['id_maquina'], $inputData['codigo_conjunto'], $inputData['descricao'], $inputData['imagem'] ?? null, $inputData['quantidade'] ?? 1));
            }
        }
        if ($requestMethod === 'PUT') {
            // Passando a imagem e a QUANTIDADE na atualização
            echo json_encode($controller->update($id, $inputData['codigo_conjunto'], $inputData['descricao'], $inputData['imagem'] ?? null, $inputData['quantidade'] ?? 1));
        }
        if ($requestMethod === 'DELETE') {
            echo json_encode($controller->delete($id));
        }
        break;
        
    case 'parametros':
        $controller = new ParametroController();
        if ($requestMethod === 'GET') echo json_encode($controller->getAll());
        if ($requestMethod === 'POST') echo json_encode($controller->create($inputData['nome_configuracao'], $inputData['diametro_arame_mm'], $inputData['preco_arame_kg'], $inputData['preco_gas_litro'], $inputData['vaa_m_min'], $inputData['vazao_gas_l_min'], $inputData['eficiencia'] ?? 0.90, $inputData['fator_k'] ?? 1.15));
        if ($requestMethod === 'PUT') echo json_encode($controller->update($id, $inputData['nome_configuracao'], $inputData['diametro_arame_mm'], $inputData['preco_arame_kg'], $inputData['preco_gas_litro'], $inputData['vaa_m_min'], $inputData['vazao_gas_l_min'], $inputData['eficiencia'] ?? 0.90, $inputData['fator_k'] ?? 1.15));
        if ($requestMethod === 'DELETE') echo json_encode($controller->delete($id));
        break;
        
    case 'soldas':
        $controller = new SoldaController();
        if ($requestMethod === 'POST') {
            echo json_encode($controller->create($inputData['id_conjunto'], $inputData['id_parametro'], $inputData['identificacao'], $inputData['perna_mm'], $inputData['comprimento_mm'], $inputData['quantidade'] ?? 1));
        }
        if ($requestMethod === 'PUT') {
            // Adicionado o método PUT para edição
            echo json_encode($controller->update($id, $inputData['id_parametro'], $inputData['identificacao'], $inputData['perna_mm'], $inputData['comprimento_mm'], $inputData['quantidade']));
        }
        if ($requestMethod === 'DELETE') {
            echo json_encode($controller->delete($id));
        }
        break;
        
    default:
        http_response_code(404);
        echo json_encode(["status" => "erro", "mensagem" => "Endpoint não encontrado."]);
        break;
}
?>