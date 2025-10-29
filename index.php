<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: /anime-watchlist/login.php");
    exit;
}

require_once __DIR__ . '/config/database.php';
include __DIR__ . '/templates/header.php';

$user_id = $_SESSION['user_id'];

$limit = 10;
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$offset = ($page - 1) * $limit;

$keyword = isset($_GET['keyword']) ? trim($_GET['keyword']) : '';
$status_filter = isset($_GET['status_filter']) ? trim($_GET['status_filter']) : '';

$where_clauses = ["user_id = :user_id"];
$params = [':user_id' => $user_id];

if (!empty($keyword)) {
    $where_clauses[] = "(title LIKE :keyword OR genre LIKE :keyword)";
    $params[':keyword'] = '%' . $keyword . '%';
}

if (!empty($status_filter)) {
    $where_clauses[] = "status = :status_filter";
    $params[':status_filter'] = $status_filter;
}

$sql = "SELECT id, title, genre, rating, status, created_at FROM anime";
$countSql = "SELECT COUNT(id) FROM anime";
$where_sql = " WHERE " . implode(' AND ', $where_clauses);
$sql .= $where_sql;
$countSql .= $where_sql;

$countStmt = $pdo->prepare($countSql);
$countStmt->execute($params);
$total_results = $countStmt->fetchColumn();
$total_pages = ceil($total_results / $limit);

$sql .= " ORDER BY created_at DESC LIMIT :limit OFFSET :offset";
$stmt = $pdo->prepare($sql);

foreach ($params as $key => &$val) {
    $param_type = ($key === ':user_id') ? PDO::PARAM_INT : PDO::PARAM_STR;
    $stmt->bindParam($key, $val, $param_type);
}
$stmt->bindParam(':limit', $limit, PDO::PARAM_INT);
$stmt->bindParam(':offset', $offset, PDO::PARAM_INT);

$stmt->execute();
$animes = $stmt->fetchAll();

function getRatingBadgeClass($rating) {
    if ($rating >= 7.5) return 'rating-high';
    if ($rating >= 5.0) return 'rating-mid';
    return 'rating-low';
}

$page_title = "Anime Watchlist";
?>

<div class="container">
    <header class="main-header">
        <h1 class="main-title">Anime Watchlist</h1>
        <div class="controls">
            <form action="/anime-watchlist/index.php" method="get" id="filterForm" class="filter-form">
                <input type="text" name="keyword" class="search-input" placeholder="Cari anime..." value="<?php echo htmlspecialchars($keyword); ?>">
                <select name="status_filter" id="statusFilter" class="filter-select">
                    <option value="">Semua Status</option>
                    <option value="Plan to Watch" <?php if ($status_filter == 'Plan to Watch') echo 'selected'; ?>>Plan to Watch</option>
                    <option value="Watching" <?php if ($status_filter == 'Watching') echo 'selected'; ?>>Watching</option>
                    <option value="Completed" <?php if ($status_filter == 'Completed') echo 'selected'; ?>>Completed</option>
                    <option value="On-Hold" <?php if ($status_filter == 'On-Hold') echo 'selected'; ?>>On-Hold</option>
                    <option value="Dropped" <?php if ($status_filter == 'Dropped') echo 'selected'; ?>>Dropped</option>
                </select>
                <button type="submit" style="display: none;"></button>
            </form>
            <button type="button" id="addAnimeBtn" class="btn btn-primary">Tambah Anime</button>
        </div>
    </header>

    <div class="data-table-wrapper">
        <table class="data-table">
            <thead>
                <tr>
                    <th class="cell-title">Judul</th>
                    <th class="cell-rating">Rating</th>
                    <th class="cell-status">Status</th>
                    <th class="cell-genre">Genre</th>
                    <th class="cell-date">Ditambahkan</th>
                    <th class="cell-actions th-center">Aksi</th>
                </tr>
            </thead>
            <tbody id="animeTableBody">
                <?php if (count($animes) > 0): ?>
                    <?php foreach ($animes as $anime): ?>
                        <tr data-id="<?php echo $anime['id']; ?>">
                            <td data-label="Judul" class="cell-title">
                                <span class="truncate-text"><?php echo htmlspecialchars($anime['title']); ?></span>
                            </td>
                            <td data-label="Rating" class="cell-rating">
                                <div class="rating-badge <?php echo getRatingBadgeClass($anime['rating']); ?>">
                                    <?php echo htmlspecialchars($anime['rating']); ?>
                                </div>
                            </td>
                            <td data-label="Status" class="cell-status"><?php echo htmlspecialchars($anime['status']); ?></td>
                            <td data-label="Genre" class="cell-genre">
                                <span class="truncate-text"><?php echo htmlspecialchars($anime['genre']); ?></span>
                            </td>
                            <td data-label="Ditambahkan" class="cell-date"><?php echo date("d M Y", strtotime($anime['created_at'])); ?></td>
                            <td data-label="Aksi" class="cell-actions">
                                <div class="action-buttons-desktop">
                                    <button type="button" class="action-btn view-btn" title="Lihat Detail">👁️</button>
                                    <button type="button" class="action-btn edit-btn" title="Edit">✏️</button>
                                    <button type="button" class="action-btn delete-btn" title="Hapus">🗑️</button>
                                </div>
                                <div class="action-menu-mobile">
                                    <button type="button" class="action-menu-btn">⋮</button>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr id="empty-row">
                        <td colspan="6" style="text-align: center; padding: 3rem;">
                            Tidak ada hasil yang ditemukan.
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <?php if ($total_pages > 1): ?>
    <nav>
        <ul class="pagination">
            <?php
                $queryParams = http_build_query(['keyword' => $keyword, 'status_filter' => $status_filter]);
            ?>
            <?php if ($page > 1): ?><li><a href="/anime-watchlist/index.php?page=<?php echo $page - 1; ?>&<?php echo $queryParams; ?>">&laquo;</a></li><?php endif; ?>
            <?php for ($i = 1; $i <= $total_pages; $i++): ?>
                <li>
                    <?php if ($i == $page): ?><span class="active"><?php echo $i; ?></span><?php else: ?><a href="/anime-watchlist/index.php?page=<?php echo $i; ?>&<?php echo $queryParams; ?>"><?php echo $i; ?></a><?php endif; ?>
                </li>
            <?php endfor; ?>
            <?php if ($page < $total_pages): ?><li><a href="/anime-watchlist/index.php?page=<?php echo $page + 1; ?>&<?php echo $queryParams; ?>">&raquo;</a></li><?php endif; ?>
        </ul>
    </nav>
    <?php endif; ?>
</div>

<?php include __DIR__ . '/templates/footer.php'; ?>