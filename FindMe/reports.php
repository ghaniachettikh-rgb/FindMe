<?php
$host     = "localhost";
$username = "root";
$password = "";
$database = "findme_db";

$conn = mysqli_connect($host, $username, $password, $database);

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

$filter = isset($_GET['filter']) ? $_GET['filter'] : 'all';

$sql = "SELECT * FROM reports";
if ($filter === 'lost' || $filter === 'found') {
    $sql .= " WHERE type = '$filter'";
} elseif (in_array($filter, ['item', 'pet', 'child', 'homeless'])) {
    $sql .= " WHERE category = '$filter'";
}
$sql .= " ORDER BY created_at DESC";

$result = mysqli_query($conn, $sql);

$totalResult = mysqli_query($conn, "SELECT COUNT(*) as c FROM reports");
$totalCount  = mysqli_fetch_assoc($totalResult)['c'];

$lostResult  = mysqli_query($conn, "SELECT COUNT(*) as c FROM reports WHERE type='lost'");
$lostCount   = mysqli_fetch_assoc($lostResult)['c'];

$foundResult = mysqli_query($conn, "SELECT COUNT(*) as c FROM reports WHERE type='found'");
$foundCount  = mysqli_fetch_assoc($foundResult)['c'];

$categoryIcons = [
    'item'     => '📦',
    'pet'      => '🐾',
    'child'    => '🧒',
    'homeless' => '🏠'
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>FindMe – Reports</title>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="css/style.css">
<link rel="stylesheet" href="css/reports.css">
</head>

<body>

<?php include 'includes/stars.php'; ?>
<?php include 'includes/sidebar.php'; ?>

<div class="main">

    <div class="reports-hero">
        <div class="reports-badge">📊 All Reports</div>
        <h1 class="reports-title">Community <span class="highlight">Reports</span></h1>
        <p class="reports-subtitle">All submitted lost & found reports</p>
    </div>

    <div class="filters">
        <a href="reports.php?filter=all"      class="filter-btn <?= $filter=='all'      ? 'active' : '' ?>">🌐 All</a>
        <a href="reports.php?filter=lost"     class="filter-btn <?= $filter=='lost'     ? 'active' : '' ?>">🔍 Lost</a>
        <a href="reports.php?filter=found"    class="filter-btn <?= $filter=='found'    ? 'active' : '' ?>">🤝 Found</a>
        <a href="reports.php?filter=item"     class="filter-btn <?= $filter=='item'     ? 'active' : '' ?>">📦 Items</a>
        <a href="reports.php?filter=pet"      class="filter-btn <?= $filter=='pet'      ? 'active' : '' ?>">🐾 Pets</a>
        <a href="reports.php?filter=child"    class="filter-btn <?= $filter=='child'    ? 'active' : '' ?>">🧒 Children</a>
        <a href="reports.php?filter=homeless" class="filter-btn <?= $filter=='homeless' ? 'active' : '' ?>">🏠 Homeless</a>
    </div>

    <div class="stats-row">
        <div class="stat-box">
            <span class="stat-num"><?= $totalCount ?></span>
            <span class="stat-label">Total Reports</span>
        </div>
        <div class="stat-box">
            <span class="stat-num"><?= $lostCount ?></span>
            <span class="stat-label">Lost</span>
        </div>
        <div class="stat-box">
            <span class="stat-num"><?= $foundCount ?></span>
            <span class="stat-label">Found</span>
        </div>
    </div>

    <?php if (mysqli_num_rows($result) > 0): ?>
    <div class="reports-grid">

        <?php while ($report = mysqli_fetch_assoc($result)): ?>
        <div class="report-card">

            <?php if ($report['image']): ?>
                <img class="report-img" src="<?= $report['image'] ?>"
                    alt="<?= htmlspecialchars($report['name']) ?>"
                    onclick="window.location.href='report-details.php?id=<?= $report['id'] ?>'">
            <?php else: ?>
                <div class="report-img-placeholder"
                    onclick="window.location.href='report-details.php?id=<?= $report['id'] ?>'">
                    <?= $categoryIcons[$report['category']] ?? '📋' ?>
                </div>
            <?php endif; ?>
[13-04-2026 21:56] Kaito: <div class="report-body">
                <div class="report-tags">
                    <span class="report-tag tag-<?= $report['type'] ?>">
                        <?= $report['type'] === 'lost' ? '🔍 Lost' : '🤝 Found' ?>
                    </span>
                    <span class="report-tag tag-category">
                        <?= $categoryIcons[$report['category']] ?? '' ?> <?= $report['category'] ?>
                    </span>
                </div>
                <div class="report-name"><?= htmlspecialchars($report['name']) ?></div>
                <div class="report-desc"><?= htmlspecialchars($report['description']) ?></div>
                <div class="report-meta">
                    <span>📍 <?= htmlspecialchars($report['location']) ?></span>
                    <span>📅 <?= date('d M Y', strtotime($report['date'])) ?></span>
                    <span>📞 <?= htmlspecialchars($report['contact']) ?></span>
                </div>

                <!-- زر الحذف -->
                <a href="delete-report.php?id=<?= $report['id'] ?>"
                   class="delete-btn"
                   onclick="return confirm('Are you sure you want to delete this report?')">
                   🗑️ Delete
                </a>

            </div>
        </div>
        <?php endwhile; ?>

    </div>
    <?php else: ?>

    <div class="empty-state">
        <div class="empty-icon">📭</div>
        <h3>No reports yet</h3>
        <p>Be the first to submit a report!</p>
        <button class="empty-btn" onclick="window.location.href='index.php'">Go to Home →</button>
    </div>

    <?php endif; ?>

</div>

<script src="js/script.js"></script>
</body>
</html>

<?php mysqli_close($conn); ?>