
<?php
session_start();

require_once __DIR__ . "/../config/database.php";

// Only logged-in admin can delete members
if (!isset($_SESSION["admin_id"])) {
    header("Location: ../login.php");
    exit;
}

// Deletion must use POST
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: view.php");
    exit;
}

// Validate CSRF token
$submittedToken = $_POST["csrf_token"] ?? "";
$sessionToken = $_SESSION["csrf_token"] ?? "";

if (
    $sessionToken === "" ||
    !hash_equals($sessionToken, $submittedToken)
) {
    exit("Invalid request. Please return to the members page.");
}

// Validate member ID
$id = filter_var(
    $_POST["id"] ?? null,
    FILTER_VALIDATE_INT
);

if (!$id || $id < 1) {
    header("Location: view.php?error=invalid");
    exit;
}

try {
    $stmt = $pdo->prepare(
        "DELETE FROM members WHERE id = ?"
    );

    $stmt->execute([$id]);

    if ($stmt->rowCount() === 1) {
        header("Location: view.php?deleted=1");
        exit;
    }

    header("Location: view.php?error=notfound");
    exit;

} catch (PDOException $e) {
    error_log($e->getMessage());

    header("Location: view.php?error=failed");
    exit;
}

