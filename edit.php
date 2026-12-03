
<?php
session_start();

require_once __DIR__ . "/../config/database.php";

// Admin authentication
if (!isset($_SESSION["admin_id"])) {
    header("Location: ../login.php");
    exit;
}

// Validate program ID
$id = filter_input(INPUT_GET, "id", FILTER_VALIDATE_INT);

if (!$id || $id < 1) {
    exit("Invalid program ID.");
}

// Create CSRF token
if (empty($_SESSION["csrf_token"])) {
    $_SESSION["csrf_token"] = bin2hex(random_bytes(32));
}

// Get existing program
$stmt = $pdo->prepare(
    "SELECT * FROM programs WHERE id = ?"
);
$stmt->execute([$id]);

$program = $stmt->fetch();

if (!$program) {
    exit("Program not found.");
}

$formData = $program;
$message = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $formData["title"] = trim($_POST["title"] ?? "");
    $formData["description"] = trim($_POST["description"] ?? "");
    $formData["program_date"] = trim($_POST["program_date"] ?? "");
    $formData["start_time"] = trim($_POST["start_time"] ?? "");
    $formData["location"] = trim($_POST["location"] ?? "");
    $formData["status"] = trim($_POST["status"] ?? "");

    $token = $_POST["csrf_token"] ?? "";

    if (!hash_equals($_SESSION["csrf_token"], $token)) {
        $message = "Invalid request. Please try again.";

    } elseif (
        $formData["title"] === "" ||
        $formData["program_date"] === "" ||
        $formData["start_time"] === "" ||
        $formData["location"] === ""
    ) {
        $message = "Please fill in all required fields.";

    } else {
        $dateObject = DateTime::createFromFormat(
            "!Y-m-d",
            $formData["program_date"]
        );

        $validDate = $dateObject &&
            $dateObject->format("Y-m-d") === $formData["program_date"];

        $validTime = preg_match(
            '/^(?:[01]\d|2[0-3]):[0-5]\d$/',
            $formData["start_time"]
        );

        $validStatus = in_array(
            $formData["status"],
            ["Planned", "Completed", "Cancelled"],
            true
        );

        if (!$validDate) {
            $message = "Please enter a valid date.";

        } elseif (!$validTime) {
            $message = "Please enter a valid time.";

        } elseif (!$validStatus) {
            $message = "Please select a valid status.";

        } else {
            try {
                $update = $pdo->prepare(
                    "UPDATE programs SET
                        title = ?,
                        description = ?,
                        program_date = ?,
                        start_time = ?,
                        location = ?,
                        status = ?
                     WHERE id = ?"
                );

                $update->execute([
                    $formData["title"],
                    $formData["description"],
                    $formData["program_date"],
                    $formData["start_time"],
                    $formData["location"],
                    $formData["status"],
                    $id
                ]);

                header("Location: index.php?updated=1");
                exit;

            } catch (PDOException $e) {
                error_log($e->getMessage());
                $message = "Program update failed. Please try again.";
            }
        }
    }
}

function h($value) {
    return htmlspecialchars(
        (string)$value,
        ENT_QUOTES,
        "UTF-8"
    );
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Program - P2P Club</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f1f5f9;
            margin: 0;
            padding: 30px 15px;
        }

        .container {
            max-width: 650px;
            margin: auto;
            background: white;
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0 3px 12px rgba(0,0,0,0.1);
        }

        h2 {
            color: #1e3a8a;
            text-align: center;
        }

        label {
            display: block;
            margin-top: 15px;
            font-weight: bold;
        }

        input, textarea, select {
            width: 100%;
            padding: 11px;
            margin-top: 7px;
            box-sizing: border-box;
            border: 1px solid #cbd5e1;
            border-radius: 5px;
        }

        textarea {
            min-height: 90px;
        }

        button {
            width: 100%;
            padding: 12px;
            margin-top: 22px;
            background: #1e40af;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }

        .error {
            background: #fee2e2;
            color: #991b1b;
            padding: 12px;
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

    <h2>Edit Club Program</h2>
    <h3>የክለብ ፕሮግራም ማስተካከያ</h3>

    <?php if ($message !== ""): ?>
        <p class="error"><?= h($message) ?></p>
    <?php endif; ?>

    <form method="POST" action="edit.php?id=<?= (int)$id ?>">

        <input type="hidden" name="csrf_token"
               value="<?= h($_SESSION["csrf_token"]) ?>">

        <label>Program Title / የፕሮግራም ርዕስ</label>
        <input type="text" name="title" maxlength="150"
               required value="<?= h($formData["title"]) ?>">

        <label>Description / መግለጫ</label>
        <textarea name="description"><?= h($formData["description"]) ?></textarea>

        <label>Program Date / ቀን</label>
        <input type="date" name="program_date" required
               value="<?= h($formData["program_date"]) ?>">

        <label>Start Time / ሰዓት</label>
        <input type="time" name="start_time" required
               value="<?= h(substr($formData["start_time"], 0, 5)) ?>">

        <label>Location / ቦታ</label>
        <input type="text" name="location" maxlength="150"
               required value="<?= h($formData["location"]) ?>">

        <label>Status / ሁኔታ</label>
        <select name="status" required>
            <option value="Planned"
                <?= $formData["status"] === "Planned" ? "selected" : "" ?>>
                Planned
            </option>

            <option value="Completed"
                <?= $formData["status"] === "Completed" ? "selected" : "" ?>>
                Completed
            </option>

            <option value="Cancelled"
                <?= $formData["status"] === "Cancelled" ? "selected" : "" ?>>
                Cancelled
            </option>
        </select>

        <button type="submit">
            Update Program / ፕሮግራሙን አስተካክል
        </button>

    </form>

    <a class="back" href="index.php">
        ← Back to Programs / ወደ Programs ተመለስ
    </a>

</div>

</body>
</html>
