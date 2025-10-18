<?php

include 'koneksi_pegawai.php';
header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    exit();
}

$name = $_POST['name'] ?? '';
$position = $_POST['position'] ?? '';
$phone = $_POST['phone'] ?? '';
$email = $_POST['email'] ?? '';
$address = $_POST['address'] ?? '';

if (empty($name) || empty($position) || empty($phone) || empty($email) || empty($address)) {
    http_response_code(400);
    echo json_encode(["success" => false, "message" => "Semua data pegawai harus diisi"]);
    exit;
}

try {
    $sql = "INSERT INTO employees (name, position, phone, email, address) VALUES (?, ?, ?, ?, ?)";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$name, $position, $phone, $email, $address]);
    http_response_code(201);
    echo json_encode(["success" => true, "message" => "Pegawai berhasil ditambahkan"]);
} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(["success" => false, "message" => "Gagal menambahkan pegawai: " . $e->getMessage()]);
}
?>