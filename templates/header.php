<?php
// Hanya mulai session jika belum aktif
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
if (!isset($_SESSION['user_id'])) {
    header("Location: /anime-watchlist/login.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($page_title) ? htmlspecialchars($page_title) : 'Anime Watchlist'; ?></title>
    <link rel="stylesheet" href="/anime-watchlist/public/css/style.css?v=<?php echo time(); ?>">
</head>
<body>
    <nav class="navbar">
        <div class="container navbar-container">
            <a class="navbar-brand" href="/anime-watchlist/index.php">
                AniWatch
            </a>
            <div class="navbar-menu">
                <span class="navbar-user">Halo, <?php echo htmlspecialchars($_SESSION['username']); ?>!</span>
                <a href="/anime-watchlist/logout.php" class="btn btn-secondary">Logout</a>
            </div>
        </div>
    </nav>
    <div id="notification-container" class="notification-container"></div>