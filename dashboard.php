
<?php
session_start();

require_once __DIR__ . "/config/database.php";

// Check Admin Login
if (!isset($_SESSION["admin_id"])) {
    header("Location: login.php");
    exit;
}

// Get total members
$stmt = $pdo->query("SELECT COUNT(*) FROM members");
$totalMembers = (int) $stmt->fetchColumn();

// Member limit
$memberLimit = 10;
$availableSpaces = max(0, $memberLimit - $totalMembers);

$adminName = htmlspecialchars(
    $_SESSION["admin_username"],
    ENT_QUOTES,
    "UTF-8"
);
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>P2P Club Dashboard</title>

<style>
* {
    box-sizing: border-box;
}

body {
    margin: 0;
    font-family: Arial, sans-serif;
    background: #f1f5f9;
    color: #243247;
}

header {
    background: #123b69;
    color: white;
    padding: 22px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: 12px;
}

header h2 {
    margin: 0;
}

.container {
    max-width: 1100px;
    margin: 30px auto;
    padding: 15px;
}

.welcome {
    margin-bottom: 25px;
}

.stats {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 20px;
}

.card {
    background: white;
    padding: 25px;
    border-radius: 12px;
    box-shadow: 0 3px 10px #0001;
}

.card h3 {
    color: #64748b;
    margin-top: 0;
}

.number {
    font-size: 35px;
    font-weight: bold;
    color: #123b69;
}

.menu {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 15px;
    margin-top: 25px;
}

.menu a {
    background: white;
    padding: 22px;
    border-radius: 10px;
    text-decoration: none;
    color: #123b69;
    font-weight: bold;
    box-shadow: 0 3px 10px #0001;
}

.menu a:hover {
    background: #dbeafe;
}

.logout {
    background: #dc3545;
    color: white;
    padding: 11px 18px;
    text-decoration: none;
    border-radius: 6px;
}

footer {
    text-align: center;
    padding: 25px;
    color: #64748b;
}

@media(max-width: 600px) {
    .stats, .menu {
        grid-template-columns: 1fr;
    }
}
</style>
</head>

<body>

<header>
    <h2>P2P CLUB</h2>

    <a href="logout.php" class="logout">
        Logout / ውጣ
    </a>
</header>

<div class="container">

    <div class="welcome">
        <h1>Dashboard / ዋና ገጽ</h1>

        <p>
            Welcome, <?= $adminName ?>!
            <br>
            እንኳን ወደ P2P Club አስተዳደር በደህና መጡ።
        </p>
    </div>

    <div class="stats">

        <div class="card">
            <h3>Total Members / ጠቅላላ አባላት</h3>
            <div class="number">
                <?= $totalMembers ?>
            </div>
        </div>

        <div class="card">
            <h3>Available Spaces / ቀሪ ቦታዎች</h3>
            <div class="number">
                <?= $availableSpaces ?>
            </div>
        </div>

    </div>

    <h2>Management / አስተዳደር</h2>

    <div class="menu">

       

        <a href="member/view.php">
            View Members / አባላትን ተመልከት
        </a>

        <a href="program/index.php">
            Club Programs / የክበብ ፕሮግራሞች
        </a>

        <a href="login.php">
            Admin Login / መግቢያ
        </a>

    </div>

    <div class="card" style="margin-top:25px;">
        <h3>Membership Status / የአባልነት ሁኔታ</h3>

        <?php if ($totalMembers >= $memberLimit): ?>

            <p style="color:red;">
                Membership is full! / የአባላት ቦታ ሞልቷል!
            </p>

        <?php else: ?>

            <p style="color:green;">
                Registration is available.
                / ምዝገባ ክፍት ነው።
            </p>

        <?php endif; ?>
    </div>

</div>

<footer>
    P2P Club Management System
    &copy; 2026
</footer>

</body>
</html>
