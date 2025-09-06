<?php
// index.php

// Default hero if none selected
$hero = $_GET['hero'] ?? 'jing';

// Secure file path
$file = "modules/" . $hero . ".php";
?>
<!DOCTYPE html>
<html>
<head>
    <title>Honor of Kings - Hero Profiles</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        nav a { margin-right: 15px; text-decoration: none; color: blue; }
        nav a:hover { text-decoration: underline; }
        .profile { border: 1px solid #ccc; padding: 20px; border-radius: 10px; }
        table { border-collapse: collapse; width: 100%; margin-top: 10px; }
        th, td { border: 1px solid #ccc; padding: 8px; text-align: center; }
        th { background: #f0f0f0; }
    </style>
</head>
<body>
    <h1>Honor of Kings - Hero Profiles</h1>

    <!-- Hero Navigation -->
    <nav>
        <a href="?hero=jing">Jing</a>
        <a href="?hero=luna">Luna</a>
        <a href="?hero=builds">Recommended Builds</a>
        <a href="?hero=tournament">Tournament Stats</a>
    </nav>
    <hr>

    <!-- Load hero module -->
    <div class="profile">
        <?php
        if (file_exists($file)) {
            include $file;
        } else {
            echo "<p>Hero profile not found.</p>";
        }
        ?>
    </div>
</body>
</html>
