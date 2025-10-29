<?php
session_start();
require_once '../config/database.php';

header('Content-Type: application/json');

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['status' => 'error', 'message' => 'Akses ditolak. Silakan login.']);
    exit;
}
$user_id = $_SESSION['user_id'];
$response = [];

if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
    if (!$id) {
        $response['status'] = 'error';
        $response['message'] = 'ID anime tidak valid.';
        echo json_encode($response);
        exit;
    }

    try {
        $stmt = $pdo->prepare("SELECT * FROM anime WHERE id = :id AND user_id = :user_id");
        $stmt->execute([':id' => $id, ':user_id' => $user_id]);
        $anime = $stmt->fetch();

        if ($anime) {
            $response['status'] = 'success';
            $response['anime'] = $anime;
        } else {
            $response['status'] = 'error';
            $response['message'] = 'Anime tidak ditemukan.';
        }
    } catch (PDOException $e) {
        $response['status'] = 'error';
        $response['message'] = 'Gagal mengambil data dari database.';
    }
    echo json_encode($response);
    exit;

} elseif ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $errors = [];
    $id = isset($_POST['id']) && !empty($_POST['id']) ? (int)$_POST['id'] : null;
    $title = trim($_POST['title'] ?? '');
    $genre = trim($_POST['genre'] ?? '');
    $rating = trim($_POST['rating'] ?? '');
    $status = $_POST['status'] ?? '';
    $review = trim($_POST['review'] ?? '');

    if (empty($title)) $errors[] = "Judul tidak boleh kosong.";
    if (!is_numeric($rating) || $rating < 0 || $rating > 10) $errors[] = "Rating harus berupa angka antara 0 dan 10.";
    $allowed_statuses = ['Watching', 'Completed', 'On-Hold', 'Dropped', 'Plan to Watch'];
    if (!in_array($status, $allowed_statuses)) $errors[] = "Status tidak valid.";

    if (!empty($errors)) {
        $response['status'] = 'error';
        $response['message'] = implode(' ', $errors);
        echo json_encode($response);
        exit;
    }

    try {
        if ($id) {
            $sql = "UPDATE anime SET title = :title, genre = :genre, rating = :rating, status = :status, review = :review WHERE id = :id AND user_id = :user_id";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([':title' => $title, ':genre' => $genre, ':rating' => $rating, ':status' => $status, ':review' => $review, ':id' => $id, ':user_id' => $user_id]);
            $response['message'] = 'Anime berhasil diperbarui!';
            $response['operation'] = 'update';
        } else {
            $sql = "INSERT INTO anime (user_id, title, genre, rating, status, review) VALUES (:user_id, :title, :genre, :rating, :status, :review)";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([':user_id' => $user_id, ':title' => $title, ':genre' => $genre, ':rating' => $rating, ':status' => $status, ':review' => $review]);
            $id = $pdo->lastInsertId();
            $response['message'] = 'Anime berhasil ditambahkan!';
            $response['operation'] = 'insert';
        }
        $response['status'] = 'success';

        $stmt = $pdo->prepare("SELECT * FROM anime WHERE id = :id AND user_id = :user_id");
        $stmt->execute([':id' => $id, ':user_id' => $user_id]);
        $response['anime'] = $stmt->fetch(PDO::FETCH_ASSOC);

    } catch (PDOException $e) {
        $response['status'] = 'error';
        $response['message'] = 'Operasi database gagal: ' . $e->getMessage();
    }
    echo json_encode($response);
    exit;
}
?>