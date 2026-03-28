<?php
// ================================================================
//  submit_feedback.php — Portfolio Feedback Form Handler
//  Validates input, saves to MySQL, redirects to index.php#contact
// ================================================================

session_start();
require_once 'config/db.php';

// Only accept POST requests
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php#contact');
    exit;
}

// ---- Check DB connection ----
if (!isset($conn) || $conn === null) {
    header('Location: index.php?msg=db_error#contact');
    exit;
}

// ---- Sanitize inputs ----
$name    = trim(htmlspecialchars($_POST['name']    ?? '', ENT_QUOTES, 'UTF-8'));
$email   = trim(htmlspecialchars($_POST['email']   ?? '', ENT_QUOTES, 'UTF-8'));
$subject = trim(htmlspecialchars($_POST['subject'] ?? '', ENT_QUOTES, 'UTF-8'));
$message = trim(htmlspecialchars($_POST['message'] ?? '', ENT_QUOTES, 'UTF-8'));
$rating  = intval($_POST['rating'] ?? 5);

// ---- Validate ----
$errors = [];
if (empty($name))    $errors[] = 'Name required';
if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL))
    $errors[] = 'Valid email required';
if (empty($message)) $errors[] = 'Message required';
if ($rating < 1 || $rating > 5) $rating = 5;

if (!empty($errors)) {
    header('Location: index.php?msg=error#contact');
    exit;
}

// ---- Insert using prepared statement ----
$stmt = $conn->prepare(
    "INSERT INTO portfolio_feedback (name, email, subject, message, rating)
     VALUES (?, ?, ?, ?, ?)"
);

if (!$stmt) {
    header('Location: index.php?msg=db_error#contact');
    exit;
}

$stmt->bind_param('ssssi', $name, $email, $subject, $message, $rating);

if ($stmt->execute()) {
    $stmt->close();
    $conn->close();
    header('Location: index.php?msg=success#contact');
} else {
    $stmt->close();
    $conn->close();
    header('Location: index.php?msg=error#contact');
}
exit;
?>
