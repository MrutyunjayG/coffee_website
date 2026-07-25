<?php
include 'config.php';

// Helpful debug: return JSON on any PHP warning/notice (dev only)
set_error_handler(function($errno, $errstr, $errfile, $errline){
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => "PHP error: $errstr in $errfile on line $errline"]);
    exit;
});

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Invalid request method']);
    exit;
}

$raw = file_get_contents('php://input');
$input = json_decode($raw, true);

if (json_last_error() !== JSON_ERROR_NONE) {
    echo json_encode(['success' => false, 'message' => 'Invalid JSON: ' . json_last_error_msg(), 'raw' => $raw]);
    exit;
}

$email = isset($input['email']) ? trim($input['email']) : '';
$password = isset($input['password']) ? $input['password'] : '';

if (empty($email) || empty($password)) {
    echo json_encode(['success' => false, 'message' => 'Email and password are required']);
    exit;
}

$sql = "SELECT id, firstName, lastName, email, phone, password FROM users WHERE email = ?";
$stmt = $conn->prepare($sql);
if (!$stmt) {
    // prepare failed
    error_log("Prepare failed: " . $conn->error);
    echo json_encode(['success' => false, 'message' => 'Server error (prepare)']);
    exit;
}
$stmt->bind_param("s", $email);

if (!$stmt->execute()) {
    error_log("Execute failed: " . $stmt->error);
    echo json_encode(['success' => false, 'message' => 'Server error (execute)']);
    $stmt->close();
    exit;
}

$result = $stmt->get_result();

if ($result && $result->num_rows === 1) {
    $user = $result->fetch_assoc();

    // If the stored password looks like a plain string (very unlikely in your case),
    // this will still fail password_verify. We keep password_verify for safety.
    if (password_verify($password, $user['password'])) {
        unset($user['password']);
        echo json_encode(['success' => true, 'message' => 'Login successful', 'user' => $user]);
    } else {
        // Don't reveal if email exists — general message
        echo json_encode(['success' => false, 'message' => 'Invalid email or password']);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'Invalid email or password']);
}

$stmt->close();
$conn->close();
?>
