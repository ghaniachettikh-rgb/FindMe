<?php
$host     = "localhost";
$username = "root";
$password = "";
$database = "findme_db";

$conn = mysqli_connect($host, $username, $password, $database);

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

$type     = isset($_GET['type']) ? $_GET['type'] : '';
$category = isset($_GET['category']) ? $_GET['category'] : '';

$validTypes      = ['lost', 'found'];
$validCategories = ['item', 'pet', 'child', 'homeless'];

if (!in_array($type, $validTypes) || !in_array($category, $validCategories)) {
    header("Location: index.php");
    exit();
}

$configs = [
    'lost' => [
        'item'  => ['badge' => '🔍 Lost · Item',  'title' => 'Lost', 'highlight' => 'Item',  'back' => 'lost.php'],
        'pet'   => ['badge' => '🔍 Lost · Pet',   'title' => 'Lost', 'highlight' => 'Pet',   'back' => 'lost.php'],
        'child' => ['badge' => '🔍 Lost · Child', 'title' => 'Lost', 'highlight' => 'Child', 'back' => 'lost.php'],
    ],
    'found' => [
        'item'     => ['badge' => '🤝 Found · Item',     'title' => 'Found', 'highlight' => 'Item',     'back' => 'found.php'],
        'pet'      => ['badge' => '🤝 Found · Pet',      'title' => 'Found', 'highlight' => 'Pet',      'back' => 'found.php'],
        'child'    => ['badge' => '🤝 Found · Child',    'title' => 'Found', 'highlight' => 'Child',    'back' => 'found.php'],
        'homeless' => ['badge' => '🤝 Found · Homeless', 'title' => 'Found', 'highlight' => 'Homeless', 'back' => 'found.php'],
    ]
];

$cfg = $configs[$type][$category];

$nameLabels = [
    'item'     => '📝 Item Name',
    'pet'      => '🐾 Pet Name / Description',
    'child'    => '🧒 Child\'s Name (if known)',
    'homeless' => '👤 Description'
];

$nameLabel = $nameLabels[$category];
$success   = isset($_GET['success']) && $_GET['success'] == '1';

mysqli_close($conn);
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>FindMe – <?= $cfg['title'] ?> <?= $cfg['highlight'] ?></title>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="css/style.css">
<link rel="stylesheet" href="css/report-form.css">
</head>

<body>

<?php include 'includes/stars.php'; ?>
<?php include 'includes/sidebar.php'; ?>

<div class="main">

    <button class="back-btn" onclick="window.location.href='<?= $cfg['back'] ?>'">← Back</button>

    <div class="form-hero">
        <div class="form-badge"><?= $cfg['badge'] ?></div>
        <h1 class="form-title"><?= $cfg['title'] ?> <span class="highlight"><?= $cfg['highlight'] ?></span></h1>
        <p class="form-subtitle">Fill in the details below to help others</p>
    </div>

    <div class="form-container">
        <form id="reportForm" action="test.php" method="POST" enctype="multipart/form-data">

            <input type="hidden" name="type" value="<?= $type ?>">
            <input type="hidden" name="category" value="<?= $category ?>">

            <div class="form-group">
                <label class="form-label"><?= $nameLabel ?></label>
                <input type="text" class="form-input" name="name"
                    placeholder="e.g. Black cat, Blue wallet..." required>
            </div>

            <div class="form-group">
                <label class="form-label">📋 Description</label>
                <textarea class="form-input form-textarea" name="description"
                    placeholder="Describe the details..." required></textarea>
            </div>

            <div class="form-group">
                <label class="form-label">📍 Location</label>
                <input type="text" class="form-input" name="location"
                    placeholder="Where was it lost/found?" required>
            </div>

            <div class="form-group">
                <label class="form-label">📅 Date</label>
                <input type="date" class="form-input" name="date"
                    value="<?= date('Y-m-d') ?>" required>
            </div>
               <div class="form-group">
                <label class="form-label">📞 Contact Info</label>
                <input type="text" class="form-input" name="contact"
                    placeholder="Phone number or email..." required>
            </div>

            <div class="form-group">
                <label class="form-label">🖼️ Upload Image (optional)</label>
                <div class="upload-area" id="uploadArea">
                    <div class="upload-icon">📁</div>
                    <p class="upload-text">Click or drag & drop an image</p>
                    <p class="upload-hint">PNG, JPG up to 5MB</p>
                    <input type="file" name="image" id="imageInput" accept="image/*" hidden>
                </div>
                <div class="image-preview" id="imagePreview" style="display:none;">
                    <img id="previewImg" src="" alt="Preview">
                    <button type="button" class="remove-img" id="removeImg">✕</button>
                </div>
            </div>

            <button type="submit" class="submit-btn">
                <span>Submit Report</span>
                <div class="btn-shine"></div>
            </button>

        </form>
    </div>

</div>

<?php if ($success): ?>
<div class="modal-overlay show" id="modalOverlay">
    <div class="modal">
        <div class="modal-icon">🎉</div>
        <h2 class="modal-title">Thank You!</h2>
        <p class="modal-text">Your report has been submitted successfully.<br>
        The community will help as soon as possible.</p>
        <div class="modal-actions">
            <button class="modal-btn primary" onclick="window.location.href='reports.php'">📊 View Reports</button>
            <button class="modal-btn secondary" onclick="window.location.href='report-form.php?type=<?= $type ?>&category=<?= $category ?>'">➕ New Report</button>
        </div>
    </div>
</div>
<?php endif; ?>

<script src="js/script.js"></script>
<script src="js/report-form.js"></script>
</body>
</html>