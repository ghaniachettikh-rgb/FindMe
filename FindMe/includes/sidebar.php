<?php
$currentPage = basename($_SERVER['PHP_SELF']);
?>

<div class="sidebar">
    <div class="logo">FindMe ✨</div>
    <a href="index.php" class="<?= $currentPage == 'index.php' ? 'active' : '' ?>">🏠 Home</a>
    <a href="lost.php" class="<?= $currentPage == 'lost.php' ? 'active' : '' ?>">🔍 Lost</a>
    <a href="found.php" class="<?= $currentPage == 'found.php' ? 'active' : '' ?>">🤝 Found</a>
    <a href="reports.php" class="<?= $currentPage == 'reports.php' ? 'active' : '' ?>">📊 Reports</a>
</div>