<?php

include 'koneksi_pegawai.php';
header('Content-Type: application/json');

try {
    $stmt = $pdo->query("SELECT id, name, position, phone, email, address FROM employees ORDER BY created_at DESC");
    $employees = $stmt->fetchAll();
    echo json_encode(["success" => true, "data" => $employees]);
} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(["success" => false, "message" => "Gagal mengambil data: " . $e->getMessage()]);
}
?>