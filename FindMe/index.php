<?php error_reporting(E_ALL); ini_set('display_errors', 1); ?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>FindMe</title>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="css/style.css">
</head>

<body>

<?php include 'includes/stars.php'; ?>
<?php include 'includes/sidebar.php'; ?>

<div class="main">

    <section class="hero">
        <h1 class="title">
            Small actions, real help <span class="heart">❤️</span>
        </h1>
        <p class="subtitle">
            A simple platform for reporting lost or found people, pets, and items, as well as helping those in need.
        </p>
    </section>

    <section class="sections">

        <div class="card lost" onclick="window.location.href='lost.php'">
            <div class="card-inner"></div>
            <div class="card-line"></div>
            <div class="card-particles">
                <div class="particle" style="width:6px;height:6px;background:#ff4d8d;top:20%;left:15%;"></div>
                <div class="particle" style="width:4px;height:4px;background:#ff8fb3;top:70%;left:80%;"></div>
                <div class="particle" style="width:5px;height:5px;background:#ff4d8d;top:50%;left:10%;"></div>
            </div>
            <div class="card-content">
                <div class="card-icon">🔍</div>
                <h2>Lost</h2>
                <p>Report a missing person, pet, or item and let the community help</p>
                <div class="card-btn">Get Started →</div>
            </div>
        </div>

        <div class="card found" onclick="window.location.href='found.php'">
            <div class="card-inner"></div>
            <div class="card-line"></div>
            <div class="card-particles">
                <div class="particle" style="width:6px;height:6px;background:#a855f7;top:20%;left:15%;"></div>
                <div class="particle" style="width:4px;height:4px;background:#c084fc;top:70%;left:80%;"></div>
                <div class="particle" style="width:5px;height:5px;background:#a855f7;top:50%;left:10%;"></div>
            </div>
            <div class="card-content">
                <div class="card-icon">🤝</div>
                <h2>Found</h2>
                <p>Report something you found and reunite it with its owner</p>
                <div class="card-btn">Get Started →</div>
            </div>
        </div>

    </section>

</div>

<script src="js/script.js"></script>
</body>
</html>