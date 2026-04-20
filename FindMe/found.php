<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>FindMe – Found</title>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="css/style.css">
<link rel="stylesheet" href="css/found.css">
</head>

<body>

<?php include 'includes/stars.php'; ?>
<?php include 'includes/sidebar.php'; ?>

<div class="main">

    <button class="back-btn" onclick="window.location.href='index.php'">← Back</button>

    <div class="found-hero">
        <div class="found-badge">🤝 Found Report</div>
        <h1 class="found-title">What did you <span class="highlight">find?</span></h1>
        <p class="found-subtitle">Choose a category to continue</p>
    </div>

    <div class="found-options">

        <div class="option-card option-item" onclick="window.location.href='report-form.php?type=found&category=item'">
            <div class="option-glow"></div>
            <div class="option-icon">📦</div>
            <div class="option-text">
                <h3>Item</h3>
                <p>Keys, wallet, phone, bag...</p>
            </div>
            <div class="option-arrow">→</div>
        </div>

        <div class="option-card option-pet" onclick="window.location.href='report-form.php?type=found&category=pet'">
            <div class="option-glow"></div>
            <div class="option-icon">🐾</div>
            <div class="option-text">
                <h3>Pet</h3>
                <p>Cat, dog, or any animal...</p>
            </div>
            <div class="option-arrow">→</div>
        </div>

        <div class="option-card option-child" onclick="window.location.href='report-form.php?type=found&category=child'">
            <div class="option-glow"></div>
            <div class="option-icon">🧒</div>
            <div class="option-text">
                <h3>Child</h3>
                <p>Found a missing child or person...</p>
            </div>
            <div class="option-arrow">→</div>
        </div>

        <div class="option-card option-homeless" onclick="window.location.href='report-form.php?type=found&category=homeless'">
            <div class="option-glow"></div>
            <div class="option-icon">🏠</div>
            <div class="option-text">
                <h3>Homeless</h3>
                <p>Someone who needs shelter or help...</p>
            </div>
            <div class="option-arrow">→</div>
        </div>

    </div>

</div>

<script src="js/script.js"></script>
</body>
</html>