<?php
session_start();
require_once __DIR__ . '/../config/database.php';

header('Content-Type: application/json');

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['status' => 'error', 'message' => 'Akses ditolak. Silakan login.']);
    exit;
}
$user_id = $_SESSION['user_id'];
$response = [];

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    $response['status'] = 'error';
    $response['message'] = 'Metode request tidak valid.';
    echo json_encode($response);
    exit;
}

$id = isset($_POST['id']) ? (int)$_POST['id'] : 0;

if ($id === 0) {
    $response['status'] = 'error';
    $response['message'] = 'ID anime tidak valid.';
    echo json_encode($response);
    exit;
}

try {
    $sql = "DELETE FROM anime WHERE id = :id AND user_id = :user_id";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([':id' => $id, ':user_id' => $user_id]);

    if ($stmt->rowCount() > 0) {
        $response['status'] = 'success';
        $response['message'] = 'Anime berhasil dihapus!';
    } else {
        $response['status'] = 'error';
        $response['message'] = 'Anime tidak ditemukan atau Anda tidak punya izin.';
    }
} catch (PDOException $e) {
    $response['status'] = 'error';
    $response['message'] = 'Operasi database gagal.';
}

echo json_encode($response);
?>