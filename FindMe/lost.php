<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>FindMe – Lost</title>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="css/style.css">
<link rel="stylesheet" href="css/lost.css">
</head>

<body>

<?php include 'includes/stars.php'; ?>
<?php include 'includes/sidebar.php'; ?>

<div class="main">

    <button class="back-btn" onclick="window.location.href='index.php'">← Back</button>

    <div class="lost-hero">
        <div class="lost-badge">🔍 Lost Report</div>
        <h1 class="lost-title">What did you <span class="highlight">lose?</span></h1>
        <p class="lost-subtitle">Choose a category to continue</p>
    </div>

    <div class="lost-options">

        <div class="option-card option-item" onclick="window.location.href='report-form.php?type=lost&category=item'">
            <div class="option-glow"></div>
            <div class="option-icon">📦</div>
            <div class="option-text">
                <h3>Item</h3>
                <p>Keys, wallet, phone, bag...</p>
            </div>
            <div class="option-arrow">→</div>
        </div>

        <div class="option-card option-pet" onclick="window.location.href='report-form.php?type=lost&category=pet'">
            <div class="option-glow"></div>
            <div class="option-icon">🐾</div>
            <div class="option-text">
                <h3>Pet</h3>
                <p>Cat, dog, or any animal...</p>
            </div>
            <div class="option-arrow">→</div>
        </div>

        <div class="option-card option-child" onclick="window.location.href='report-form.php?type=lost&category=child'">
            <div class="option-glow"></div>
            <div class="option-icon">🧒</div>
            <div class="option-text">
                <h3>Child</h3>
                <p>Missing child or person...</p>
            </div>
            <div class="option-arrow">→</div>
        </div>

    </div>

</div>

<script src="js/script.js"></script>
</body>
</html>