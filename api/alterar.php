<?php
require "../controller/class.UsuarioController.php";

header("Content-Type: application/json");
$controller = new UsuarioController();
$method = $_SERVER['REQUEST_METHOD'];

 if (!isset($_SESSION['userId'])) {
     http_response_code(401);
     echo json_encode(["erro" => "5"]);
     exit;
}

if ($method === "GET") {
    echo json_encode($controller->getById($_SESSION['userId']));
    exit;
}

if ($method === "PUT") {
    $data = json_decode(file_get_contents("php://input"), true);

    if (empty($data['nome']) || empty($data['senha'])) {
    echo json_encode([
        "status" => 1,
        "msg" => "nome e senha são obrigatórios"
    ]);
    exit;
}
   $pdo = Banco::getConexao();

$nome = $data['nome'];

$sql = "SELECT id FROM usuarios 
        WHERE nome = :nome 
        AND id != :id 
        LIMIT 1";

$stmt = $pdo->prepare($sql);
$stmt->bindParam(':nome', $nome);
$stmt->bindParam(':id', $_SESSION['userId']);
$stmt->execute();

if ($stmt->fetch()) {
    echo json_encode([
        "erro" => 2,
        "msg" => "usuário em uso"
    ]);
    exit;
}




    echo json_encode([
        "erro"=>0,
        "msg"=>"operação feita com sucesso.",
        "sla"=>$controller->update($_SESSION['userId'], $data)
    ]);
    exit;
}

http_response_code(405);
echo json_encode(["erro" => "Método não permitido"]);
