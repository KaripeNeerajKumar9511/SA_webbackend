<?php
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST');
header('Access-Control-Allow-Headers: Content-Type');

$servername = "localhost";
$username = "root"; // default XAMPP
$password = "";     // default XAMPP
$dbname = "specanciens";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Handling file upload
$photoPath = null;
if (isset($_FILES['photo'])) {
    $photo = $_FILES['photo'];
    $targetDir = "uploads/";
    if (!file_exists($targetDir)) {
        mkdir($targetDir, 0777, true);
    }
    $photoPath = $targetDir . basename($photo['name']);
    move_uploaded_file($photo['tmp_name'], $photoPath);
}

// Get POST data
$name = $_POST['name'];
$graduationYear = $_POST['graduationYear'];
$mobile = $_POST['mobile'];
$whatsapp = $_POST['whatsapp'];
$organization = $_POST['organization'] ?? '';
$designation = $_POST['designation'] ?? '';
$primarySkills = $_POST['primarySkills'] ?? '';
$secondarySkills = $_POST['secondarySkills'] ?? '';
$about = $_POST['about'] ?? '';

// Insert into database
$stmt = $conn->prepare("INSERT INTO mentorship_registrations (name, graduationYear, mobile, whatsapp, organization, designation, primarySkills, secondarySkills, about, photo) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
$stmt->bind_param("ssiiisssss", $name, $graduationYear, $mobile, $whatsapp, $organization, $designation, $primarySkills, $secondarySkills, $about, $photoPath);

if ($stmt->execute()) {
    echo json_encode(["status" => "success", "message" => "Registration saved."]);
} else {
    echo json_encode(["status" => "error", "message" => $stmt->error]);
}

$stmt->close();
$conn->close();
?>
