
<?php
session_start();

require_once __DIR__ . "/../config/database.php";

// Admin authentication
if (!isset($_SESSION["admin_id"])) {
    header("Location: ../login.php");
    exit;
}

// Get all programs
$stmt = $pdo->query(
    "SELECT id, title, description, program_date,
            start_time, location, status
     FROM programs
     ORDER BY program_date DESC, start_time DESC"
);

$programs = $stmt->fetchAll();

function h($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, "UTF-8");
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>P2P Club Programs</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f1f5f9;
            margin: 0;
            padding: 25px;
        }

        .container {
            max-width: 1100px;
            margin: auto;
            background: white;
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0 3px 12px rgba(0,0,0,0.1);
            overflow-x: auto;
        }

        h2 {
            color: #1e3a8a;
        }

        .add-button {
            display: inline-block;
            background: #1e40af;
            color: white;
            padding: 11px 16px;
            text-decoration: none;
            border-radius: 5px;
            margin: 10px 0 20px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 800px;
        }

        th, td {
            padding: 12px;
            border: 1px solid #e2e8f0;
            text-align: left;
        }

        th {
            background: #1e40af;
            color: white;
        }

        tr:nth-child(even) {
            background: #f8fafc;
        }

        .empty {
            background: #fef3c7;
            padding: 15px;
            border-radius: 5px;
        }

        .back {
            display: inline-block;
            margin-top: 20px;
            color: #1e40af;
            text-decoration: none;
        }
    </style>
</head>

<body>

<div class="container">

    <h2>P2P Club Programs</h2>
    <h3>የP2P Club ፕሮግራሞች</h3>
    <?php if (isset($_GET["added"]) && $_GET["added"] === "1"): ?>
    <p style="background:#dcfce7;color:#166534;padding:12px;border-radius:5px;">
        Program added successfully! / ፕሮግራሙ በትክክል ተመዝግቧል።
    </p>
<?php endif; ?>

    <a class="add-button" href="add.php">
        + Add New Program / አዲስ ፕሮግራም ጨምር
    </a>

    <h3>Total Programs: <?= count($programs) ?></h3>

    <?php if (count($programs) > 0): ?>

        <table>
            <thead>
                <tr>
                    <th>No.</th>
                    <th>Program Title</th>
                    <th>Description</th>
                    <th>Date</th>
                    <th>Time</th>
                    <th>Location</th>
                    <th>Status</th>
                </tr>
            </thead>

            <tbody>
                <?php foreach ($programs as $index => $program): ?>
                    <tr>
                        <td><?= $index + 1 ?></td>
                        <td><?= h($program["title"]) ?></td>
                        <td><?= h($program["description"]) ?></td>
                        <td><?= h($program["program_date"]) ?></td>
                        <td><?= h($program["start_time"]) ?></td>
                        <td><?= h($program["location"]) ?></td>
                        <td><?= h($program["status"]) ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

    <?php else: ?>

        <p class="empty">
            No programs registered yet.
            / እስካሁን ምንም ፕሮግራም አልተመዘገበም።
        </p>

    <?php endif; ?>

    <a class="back" href="../dashboard.php">
        ← Back to Dashboard / ወደ Dashboard ተመለስ
    </a>

</div>

</body>
</html>
