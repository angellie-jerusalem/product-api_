<?php
header("Content-Type: application/json");
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET, POST, PUT, DELETE");
header("Access-Control-Allow-Headers: Content-Type");

include 'db.php';

$method = $_SERVER['REQUEST_METHOD'];
$uri    = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$parts  = explode('/', trim($uri, '/'));

// Extract ID if present: /product-api/index.php/api/products/5
$id = isset($parts[count($parts) - 1]) && is_numeric($parts[count($parts) - 1])
      ? (int)$parts[count($parts) - 1]
      : null;

switch ($method) {

    // GET /api/products  — get all products
    // GET /api/products/{id}  — get one product
    case 'GET':
        if ($id) {
            $stmt = $conn->prepare("SELECT * FROM products WHERE id = ?");
            $stmt->bind_param("i", $id);
            $stmt->execute();
            $result = $stmt->get_result()->fetch_assoc();
            echo json_encode($result ?? ["error" => "Not found"]);
        } else {
            $result = $conn->query("SELECT * FROM products");
            $rows = [];
            while ($row = $result->fetch_assoc()) $rows[] = $row;
            echo json_encode($rows);
        }
        break;

    // POST /api/products  — create new product
    case 'POST':
        $data = json_decode(file_get_contents("php://input"), true);
        $stmt = $conn->prepare("INSERT INTO products (product, price) VALUES (?, ?)");
        $stmt->bind_param("sd", $data['product'], $data['price']);
        $stmt->execute();
        echo json_encode(["message" => "Product created", "id" => $conn->insert_id]);
        break;

    // PUT /api/products/{id}  — update product
    case 'PUT':
        $data = json_decode(file_get_contents("php://input"), true);
        $stmt = $conn->prepare("UPDATE products SET product=?, price=? WHERE id=?");
        $stmt->bind_param("sdi", $data['product'], $data['price'], $id);
        $stmt->execute();
        echo json_encode(["message" => "Product updated"]);
        break;

    // DELETE /api/products/{id}  — delete product
    case 'DELETE':
        $stmt = $conn->prepare("DELETE FROM products WHERE id=?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        echo json_encode(["message" => "Product deleted"]);
        break;

    default:
        http_response_code(405);
        echo json_encode(["error" => "Method not allowed"]);
}

$conn->close();
?>