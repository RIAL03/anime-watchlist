<?php
session_start();
session_unset();
session_destroy();

header("Location: /anime-watchlist/login.php");
exit;
?>