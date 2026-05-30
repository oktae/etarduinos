<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST');

$host = 'db';
$dbname = 'arduino_db';
$user = 'jsarduinos';
$password = 'devops2026';

$method = $_SERVER['REQUEST_METHOD'];

try {
    $pdo = new PDO("pgsql:host=$host;dbname=$dbname", $user, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    if ($method === 'GET') {
        $stmt = $pdo->query("SELECT id, nombre, precio, stock FROM productos ORDER BY id");
        $productos = $stmt->fetchAll(PDO::FETCH_ASSOC);
        echo json_encode($productos);
    } 
    elseif ($method === 'POST') {
        $data = json_decode(file_get_contents('php://input'), true);
        $carrito = $data['carrito'];
        
        $pdo->beginTransaction();
        try {
            foreach ($carrito as $item) {
                $stmt = $pdo->prepare("UPDATE productos SET stock = stock - ? WHERE id = ? AND stock >= ?");
                $stmt->execute([$item['cantidad'], $item['id'], $item['cantidad']]);
                if ($stmt->rowCount() == 0) {
                    throw new Exception("Stock insuficiente para producto: " . $item['nombre']);
                }
            }
            $pdo->commit();
            echo json_encode(["success" => true, "message" => "Compra realizada"]);
        } catch (Exception $e) {
            $pdo->rollBack();
            echo json_encode(["success" => false, "message" => $e->getMessage()]);
        }
    }
} catch (PDOException $e) {
    echo json_encode(["error" => $e->getMessage()]);
}
?>
