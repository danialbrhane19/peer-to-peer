
<?php
session_start();

require_once __DIR__ . "/../config/database.php";

// Only logged-in admin can view members
if (!isset($_SESSION["admin_id"])) {
    header("Location: ../login.php");
    exit;
}

// Get all members
$stmt = $pdo->query(
    "SELECT id, full_name, student_id, gmail,
            department, study_year, phone, created_at
     FROM members
     ORDER BY id DESC"
);

$members = $stmt->fetchAll();

function h($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, "UTF-8");
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Members - P2P Club</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f1f5f9;
            margin: 0;
            padding: 25px;
        }

        .container {
            max-width: 1200px;
            margin: auto;
            background: white;
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0 3px 12px rgba(0,0,0,0.1);
            overflow-x: auto;
        }

        h2 {
            color: #1e3a8a;
            text-align: center;
        }

        .count {
            background: #dbeafe;
            padding: 12px;
            border-radius: 5px;
            margin-bottom: 18px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 850px;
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

        .back {
            display: inline-block;
            margin-top: 20px;
            color: #1e40af;
            text-decoration: none;
        }

        .empty {
            padding: 15px;
            background: #fef3c7;
            border-radius: 5px;
        }
    </style>
</head>

<body>

<div class="container">

    <h2>P2P Club Members</h2>
    <h3>የP2P Club አባላት ዝርዝር</h3>

    <div class="count">
        Total Members / ጠቅላላ አባላት:
        <strong><?= count($members) ?> / 10</strong>
    </div>

    <?php if (count($members) > 0): ?>

        <table>
            <thead>
                <tr>
                    <th>No.</th>
                    <th>Full Name</th>
                    <th>Student ID</th>
                    <th>Gmail</th>
                    <th>Department</th>
                    <th>Study Year</th>
                    <th>Phone</th>
                    <th>Registration Date</th>
                    <th>Action</th>
                    <th>delete</th>

                </tr>
            </thead>

            <tbody>
                <?php foreach ($members as $index => $member): ?>
                    <tr>
                        
                        <td><?= $index + 1 ?></td>
                        <td><?= h($member["full_name"]) ?></td>
                        <td><?= h($member["student_id"]) ?></td>
                        <td><?= h($member["gmail"]) ?></td>
                        <td><?= h($member["department"]) ?></td>
                        <td><?= h($member["study_year"]) ?></td>
                        <td><?= h($member["phone"]) ?></td>
                        <td><?= h($member["created_at"]) ?></td>
                        <td>
    <a href="edit.php?id=<?= (int)$member['id'] ?>">
        Edit / አስተካክል
    </a>
    <td>
    

    <form method="POST"
          action="delete.php"
          onsubmit="return confirm('Are you sure you want to delete this member? / ይህን አባል መሰረዝ ትፈልጋለህ?');"
          style="display:inline;">

        <input type="hidden" name="id"
               value="<?= (int)$member['id'] ?>">

        <input type="hidden" name="csrf_token"
               value="<?= h($_SESSION['csrf_token']) ?>">

        <button type="submit"
                style="background:#dc2626;color:white;padding:7px 10px;border:0;border-radius:4px;cursor:pointer;">
            Delete / ሰርዝ
        </button>
    </form>
</td>
</td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

    <?php else: ?>

        <p class="empty">
            No members registered yet. / እስካሁን ምንም አባል አልተመዘገበም።
        </p>

    <?php endif; ?>

    <a class="back" href="../dashboard.php">
        ← Back to Dashboard / ወደ Dashboard ተመለስ
    </a>

</div>

</body>
</html>
