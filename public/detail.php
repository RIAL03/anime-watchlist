<?php
require_once __DIR__ . '/../config/database.php';
include __DIR__ . '/../templates/header.php';

$user_id = $_SESSION['user_id'];
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($id === 0) {
    header("Location: /anime-watchlist/index.php?status=error&message=ID tidak valid.");
    exit;
}

$stmt = $pdo->prepare("SELECT * FROM anime WHERE id = :id AND user_id = :user_id");
$stmt->execute([':id' => $id, ':user_id' => $user_id]);
$anime = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$anime) {
    header("Location: /anime-watchlist/index.php?status=error&message=Anime tidak ditemukan atau Anda tidak punya akses.");
    exit;
}

$page_title = "Detail: " . htmlspecialchars($anime['title']);
?>

<div class="container" style="padding-top: 2rem; padding-bottom: 2rem;">
    <h2 style="margin-bottom: 1.5rem; font-weight: 600;">Detail Anime</h2>
    <div class="card" style="background-color: #212121; border-radius: 8px; border: 1px solid #333; overflow: hidden;">
        <div class="card-header" style="padding: 1.5rem; border-bottom: 1px solid #333;">
            <h3 style="font-size: 1.5rem; line-height: 1.4; overflow-wrap: break-word;"><?php echo htmlspecialchars($anime['title']); ?></h3>
        </div>
        <div class="card-body" style="padding: 1.5rem;">
            <p><strong>Genre:</strong> <?php echo htmlspecialchars($anime['genre'] ?: '-'); ?></p>
            <p><strong>Rating:</strong> <?php echo htmlspecialchars($anime['rating']); ?> / 10</p>
            <p><strong>Status:</strong> <?php echo htmlspecialchars($anime['status']); ?></p>
            <p><strong>Review:</strong></p>
            <div class="detail-review">
                <?php echo nl2br(htmlspecialchars($anime['review'] ?: 'Tidak ada review.')); ?>
            </div>
            <p style="margin-top: 1.5rem;"><small style="color: #888;">Ditambahkan pada: <?php echo date("d F Y, H:i", strtotime($anime['created_at'])); ?></small></p>
            <a href="/anime-watchlist/index.php" class="btn btn-primary" style="margin-top: 2rem;">Kembali ke Daftar</a>
        </div>
    </div>
</div>

<?php include __DIR__ . '/../templates/footer.php'; ?>