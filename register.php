<?php
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Headers: Content-Type");
header("Content-Type: application/json");

include "config.php";

// Read JSON input
$data = json_decode(file_get_contents("php://input"), true);

if (!$data) {
    echo json_encode(["success" => false, "message" => "Invalid input"]);
    exit;
}

$firstName   = $data['firstName'] ?? '';
$lastName    = $data['lastName'] ?? '';
$email       = $data['email'] ?? '';
$phone       = $data['phone'] ?? '';
$state       = $data['state'] ?? '';
$city        = $data['city'] ?? '';
$address     = $data['address'] ?? '';
$gender      = $data['gender'] ?? '';
$nationality = $data['nationality'] ?? '';
$password    = password_hash($data['password'] ?? '', PASSWORD_DEFAULT);

// Validate required fields
if (empty($firstName) || empty($lastName) || empty($email) || empty($phone) ||
    empty($state) || empty($city) || empty($address) ||
    empty($gender) || empty($nationality) || empty($password)) {
    echo json_encode(["success" => false, "message" => "Missing fields"]);
    exit;
}

// Check if email already exists
$check = $conn->prepare("SELECT id FROM users WHERE email = ?");
$check->bind_param("s", $email);
$check->execute();
$result = $check->get_result();
if ($result->num_rows > 0) {
    echo json_encode(["success" => false, "message" => "Email already registered"]);
    exit;
}

// Insert user
$stmt = $conn->prepare("
    INSERT INTO users (firstName, lastName, email, phone, state, city, address, gender, nationality, password)
    VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
");
$stmt->bind_param("ssssssssss", $firstName, $lastName, $email, $phone, $state, $city, $address, $gender, $nationality, $password);

if ($stmt->execute()) {
    echo json_encode(["success" => true, "message" => "Registration successful"]);
} else {
    echo json_encode(["success" => false, "message" => "Database error: " . $stmt->error]);
}

$stmt->close();
$conn->close();
?>
