<?php
$host     = "localhost";
$username = "root";
$password = "";
$database = "findme_db";

$conn = mysqli_connect($host, $username, $password, $database);

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;

$sql    = "SELECT * FROM reports WHERE id = $id";
$result = mysqli_query($conn, $sql);

if (mysqli_num_rows($result) === 0) {
    header("Location: reports.php");
    exit();
}

$report = mysqli_fetch_assoc($result);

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
<title>FindMe – <?= htmlspecialchars($report['name']) ?></title>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="css/style.css">
<link rel="stylesheet" href="css/report-details.css">
</head>

<body>

<?php include 'includes/stars.php'; ?>
<?php include 'includes/sidebar.php'; ?>

<div class="main">

    <button class="back-btn" onclick="window.location.href='reports.php'">← Back to Reports</button>

    <div class="detail-card">

        <?php if ($report['image']): ?>
            <div class="detail-img-wrap">
                <img class="detail-img" src="<?= $report['image'] ?>"
                    alt="<?= htmlspecialchars($report['name']) ?>">
            </div>
        <?php else: ?>
            <div class="detail-img-placeholder">
                <?= $categoryIcons[$report['category']] ?? '📋' ?>
            </div>
        <?php endif; ?>

        <div class="detail-body">

            <div class="detail-tags">
                <span class="report-tag tag-<?= $report['type'] ?>">
                    <?= $report['type'] === 'lost' ? '🔍 Lost' : '🤝 Found' ?>
                </span>
                <span class="report-tag tag-category">
                    <?= $categoryIcons[$report['category']] ?? '' ?> <?= $report['category'] ?>
                </span>
            </div>

            <h1 class="detail-name"><?= htmlspecialchars($report['name']) ?></h1>

            <div class="detail-section">
                <h3>📋 Description</h3>
                <p><?= nl2br(htmlspecialchars($report['description'])) ?></p>
            </div>

            <div class="detail-info-grid">
                <div class="detail-info-item">
                    <span class="info-icon">📍</span>
                    <div>
                        <span class="info-label">Location</span>
                        <span class="info-value"><?= htmlspecialchars($report['location']) ?></span>
                    </div>
                </div>
                <div class="detail-info-item">
                    <span class="info-icon">📅</span>
                    <div>
                        <span class="info-label">Date</span>
                        <span class="info-value"><?= date('d M Y', strtotime($report['date'])) ?></span>
                    </div>
                </div>
                <div class="detail-info-item">
                    <span class="info-icon">📞</span>
                    <div>
                        <span class="info-label">Contact</span>
                        <span class="info-value"><?= htmlspecialchars($report['contact']) ?></span>
                    </div>
                </div>
                <div class="detail-info-item">
                    <span class="info-icon">🕐</span>
                    <div>
                        <span class="info-label">Submitted</span>
                        <span class="info-value"><?= date('d M Y, H:i', strtotime($report['created_at'])) ?></span>
                    </div>
                </div>
            </div>
[13-04-2026 21:58] Kaito: <!-- زر الحذف -->
            <a href="delete-report.php?id=<?= $report['id'] ?>"
               class="delete-btn-detail"
               onclick="return confirm('Are you sure you want to delete this report?')">
               🗑️ Delete Report
            </a>

        </div>
    </div>

</div>

<script src="js/script.js"></script>
</body>
</html>

<?php mysqli_close($conn); ?>