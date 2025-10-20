<?php
header("Content-Type: application/json");
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type");

$servername = "localhost";
$username = "root";
$password = "";
$dbname = "product_db";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    http_response_code(500);
    echo json_encode(["error" => "Veritabanı bağlantı hatası"]);
    exit();
}

function sendResponse($status, $data) {
    http_response_code($status);
    echo json_encode($data);
    exit();
}

$method = $_SERVER['REQUEST_METHOD'];

switch ($method) {
    // Tüm ürünleri listele
    case 'GET':
        if (isset($_GET['id'])) {
            $id = intval($_GET['id']);
            $result = $conn->query("SELECT * FROM products WHERE id = $id");
            if ($result->num_rows > 0) {
                sendResponse(200, $result->fetch_assoc());
            } else {
                sendResponse(404, ["error" => "Ürün bulunamadı"]);
            }
        } else {
            $result = $conn->query("SELECT * FROM products");
            $products = [];
            while ($row = $result->fetch_assoc()) {
                $products[] = $row;
            }
            sendResponse(200, $products);
        }
        break;

    // Yeni ürün ekle
    case 'POST':
        $data = json_decode(file_get_contents("php://input"), true);
        if (!isset($data['name'], $data['sku'], $data['price'], $data['category'], $data['stock'])) {
            sendResponse(400, ["error" => "Tüm alanlar doldurulmalı"]);
        }

        $name = $conn->real_escape_string($data['name']);
        $sku = $conn->real_escape_string($data['sku']);
        $price = floatval($data['price']);
        $category = $conn->real_escape_string($data['category']);
        $stock = intval($data['stock']);

        $sql = "INSERT INTO products (name, sku, price, category, stock) 
                VALUES ('$name', '$sku', $price, '$category', $stock)";
        if ($conn->query($sql)) {
            sendResponse(201, ["message" => "Ürün eklendi", "id" => $conn->insert_id]);
        } else {
            sendResponse(500, ["error" => "Ürün eklenemedi"]);
        }
        break;

    // Ürünü güncelle
    case 'PUT':
        if (!isset($_GET['id'])) {
            sendResponse(400, ["error" => "ID parametresi gerekli"]);
        }

        $id = intval($_GET['id']);
        $data = json_decode(file_get_contents("php://input"), true);
        if (!$data) {
            sendResponse(400, ["error" => "Geçersiz JSON"]);
        }

        $fields = [];
        foreach ($data as $key => $value) {
            $safeValue = $conn->real_escape_string($value);
            $fields[] = "$key='$safeValue'";
        }

        $sql = "UPDATE products SET " . implode(", ", $fields) . " WHERE id = $id";
        if ($conn->query($sql)) {
            if ($conn->affected_rows > 0) {
                sendResponse(200, ["message" => "Ürün güncellendi"]);
            } else {
                sendResponse(404, ["error" => "Ürün bulunamadı"]);
            }
        } else {
            sendResponse(500, ["error" => "Güncelleme başarısız"]);
        }
        break;

    // Ürünü sil ve ID’leri yeniden düzenle
    case 'DELETE':
        if (!isset($_GET['id'])) {
            sendResponse(400, ["error" => "ID parametresi gerekli"]);
        }

        $id = intval($_GET['id']);
        $result = $conn->query("DELETE FROM products WHERE id = $id");

        if ($conn->affected_rows === 0) {
            sendResponse(404, ["error" => "Silinecek ürün bulunamadı"]);
        }

        // ID’leri yeniden sırala
        $conn->query("SET @count = 0");
        $conn->query("UPDATE products SET id = @count:=@count+1");
        $conn->query("ALTER TABLE products AUTO_INCREMENT = 1");

        sendResponse(200, ["message" => "Ürün silindi ve ID’ler yeniden düzenlendi"]);
        break;

    default:
        sendResponse(405, ["error" => "Geçersiz HTTP yöntemi"]);
}

$conn->close();
?>
