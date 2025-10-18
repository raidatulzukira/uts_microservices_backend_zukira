<?php

include 'koneksi_pegawai.php';
header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'PUT') {
    http_response_code(405);
    exit();
}

$id = $_GET['id'] ?? null;

parse_str(file_get_contents("php://input"), $put_vars);

$name = $put_vars['name'] ?? '';
$position = $put_vars['position'] ?? '';
$phone = $put_vars['phone'] ?? '';
$email = $put_vars['email'] ?? '';
$address = $put_vars['address'] ?? '';

if (!$id) {
    http_response_code(400);
    echo json_encode(["success" => false, "message" => "ID pegawai dibutuhkan"]);
    exit;
}


try {
    $sql = "UPDATE employees SET name=?, position=?, phone=?, email=?, address=? WHERE id=?";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$name, $position, $phone, $email, $address, $id]);
    echo json_encode(["success" => true, "message" => "Data pegawai berhasil diupdate"]);
} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(["success" => false, "message" => "Gagal update: " . $e->getMessage()]);
}
?>