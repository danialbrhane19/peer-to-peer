
<?php
session_start();

require_once __DIR__ . "/../config/database.php";

// Only logged-in admin can add programs
if (!isset($_SESSION["admin_id"])) {
    header("Location: ../login.php");
    exit;
}

// Create CSRF token
if (empty($_SESSION["csrf_token"])) {
    $_SESSION["csrf_token"] = bin2hex(random_bytes(32));
}

$message = "";
$messageType = "";

$title = "";
$description = "";
$programDate = "";
$startTime = "";
$location = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $title = trim($_POST["title"] ?? "");
    $description = trim($_POST["description"] ?? "");
    $programDate = trim($_POST["program_date"] ?? "");
    $startTime = trim($_POST["start_time"] ?? "");
    $location = trim($_POST["location"] ?? "");
    $token = $_POST["csrf_token"] ?? "";

    if (!hash_equals($_SESSION["csrf_token"], $token)) {
        $message = "Invalid request. Please try again.";
        $messageType = "error";

    } elseif (
        $title === "" ||
        $programDate === "" ||
        $startTime === "" ||
        $location === ""
    ) {
        $message = "Please fill in all required fields.";
        $messageType = "error";

    } else {
        // Validate date format
        $dateObject = DateTime::createFromFormat("!Y-m-d", $programDate);

        $validDate = $dateObject &&
            $dateObject->format("Y-m-d") === $programDate;

        // Validate time format (24-hour clock)
        $validTime = preg_match(
            '/^(?:[01]\d|2[0-3]):[0-5]\d$/',
            $startTime
        );

        if (!$validDate) {
            $message = "Please enter a valid program date.";
            $messageType = "error";

        } elseif (!$validTime) {
            $message = "Please enter a valid program time.";
            $messageType = "error";

        } else {
            try {
                $stmt = $pdo->prepare(
                    "INSERT INTO programs
                    (title, description, program_date,
                     start_time, location, status)
                    VALUES (?, ?, ?, ?, ?, 'Planned')"
                );

                $stmt->execute([
                    $title,
                    $description,
                    $programDate,
                    $startTime,
                    $location
                ]);

                header("Location: index.php?added=1");
                exit;

            } catch (PDOException $e) {
                error_log($e->getMessage());

                $message = "Program could not be saved. Please try again.";
                $messageType = "error";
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

    <title>Add Program - P2P Club</title>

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
            text-align: center;
            color: #1e3a8a;
        }

        label {
            display: block;
            margin-top: 16px;
            font-weight: bold;
        }

        input, textarea {
            width: 100%;
            padding: 11px;
            margin-top: 7px;
            box-sizing: border-box;
            border: 1px solid #cbd5e1;
            border-radius: 5px;
            font-size: 15px;
        }

        textarea {
            min-height: 100px;
            resize: vertical;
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
            font-size: 16px;
        }

        button:hover {
            background: #1d4ed8;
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

    <h2>Add New Club Program</h2>
    <h3>አዲስ የክለብ ፕሮግራም መመዝገቢያ</h3>

    <?php if ($message !== ""): ?>
        <p class="<?= h($messageType) ?>">
            <?= h($message) ?>
        </p>
    <?php endif; ?>

    <form method="POST" action="">

        <input
            type="hidden"
            name="csrf_token"
            value="<?= h($_SESSION["csrf_token"]) ?>"
        >

        <label>Program Title / የፕሮግራሙ ርዕስ</label>
        <input
            type="text"
            name="title"
            maxlength="150"
            required
            value="<?= h($title) ?>"
            placeholder="Example: Weekly Meeting"
        >

        <label>Description / መግለጫ</label>
        <textarea
            name="description"
            placeholder="Write program details..."
        ><?= h($description) ?></textarea>

        <label>Program Date / የፕሮግራሙ ቀን</label>
        <input
            type="date"
            name="program_date"
            required
            value="<?= h($programDate) ?>"
        >

        <label>Start Time / የመጀመሪያ ሰዓት</label>
        <input
            type="time"
            name="start_time"
            required
            value="<?= h($startTime) ?>"
        >

        <label>Location / ቦታ</label>
        <input
            type="text"
            name="location"
            maxlength="150"
            required
            value="<?= h($location) ?>"
            placeholder="Example: Mekelle University"
        >

        <button type="submit">
            Save Program / ፕሮግራሙን መዝግብ
        </button>

    </form>

    <a class="back" href="index.php">
        ← Back to Programs / ወደ Programs ተመለስ
    </a>

</div>

</body>
</html>
