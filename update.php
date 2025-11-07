<?php
require "db.php";

// ✅ Validate ID
$id = (int)($_POST['id'] ?? 0);
if ($id <= 0) exit("Invalid ID.");

// ✅ Required fields
$fullname = trim($_POST['fullname'] ?? '');
$email    = trim($_POST['email'] ?? '');
$phone    = trim($_POST['phone'] ?? '');

if ($fullname === '' || $email === '' || $phone === '') {
    exit("Name, Email, Phone are required.");
}

// ✅ Optional fields
$age = $_POST['age'] !== '' ? (int)$_POST['age'] : null;
$dob = $_POST['dob'] ?: null;
$gender = $_POST['gender'] ?: null;
$address = $_POST['address'] ?: null;
$state = $_POST['state'] ?: null;
$score = $_POST['score'] !== '' ? (int)$_POST['score'] : null;
$skills = $_POST['skills'] ?: null;
$website = $_POST['website'] ?: null;
$color = $_POST['color'] ?: null;
$slot = $_POST['slot'] ?: null;
$linkedin = $_POST['linkedin'] ?: null;
$experience = $_POST['experience'] !== '' ? (int)$_POST['experience'] : null;
$marital = $_POST['marital'] ?: null;
$agreement = isset($_POST['agreement']) ? 1 : 0;
$country = $_POST['country'] ?: null;
$pincode = $_POST['pincode'] !== '' ? (int)$_POST['pincode'] : null;
$favmonth = $_POST['favmonth'] ?: null;
$appointment = $_POST['appointment'] ?: null;

// ✅ File upload helper
function save_upload($field, $allowed, $prefix) {
    if (!isset($_FILES[$field]) || $_FILES[$field]['error'] !== UPLOAD_ERR_OK) return null;

    $ext = strtolower(pathinfo($_FILES[$field]['name'], PATHINFO_EXTENSION));
    if (!in_array($ext, $allowed)) return null;

    if (!is_dir('uploads')) mkdir('uploads', 0777, true);

    $new = $prefix . '_' . time() . '_' . bin2hex(random_bytes(3)) . '.' . $ext;
    move_uploaded_file($_FILES[$field]['tmp_name'], "uploads/$new");

    return "uploads/$new";
}

$photo  = save_upload('photo',  ['jpg','jpeg','png'], 'photo');
$resume = save_upload('resume', ['pdf','doc','docx'], 'resume');

// ✅ Optional password update
$passwordSql = "";
$passwordType = "";
$passwordValue = null;

if (!empty($_POST['password'])) {
    $passwordSql = ", password=?";
    $passwordType = "s";
    $passwordValue = password_hash($_POST['password'], PASSWORD_BCRYPT);
}

// ✅ Build main SQL
$sql = "UPDATE registrations SET
 fullname=?, email=?, phone=?,
 age=?, dob=?, gender=?, address=?, state=?,
 score=?, skills=?, website=?, color=?, slot=?, linkedin=?,
 experience=?, marital=?, agreement=?, country=?, pincode=?, favmonth=?, appointment=?";

$types = "sssisssssissssississi";

$params = [
    $fullname, $email, $phone,
    $age, $dob, $gender, $address, $state,
    $score, $skills, $website, $color, $slot, $linkedin,
    $experience, $marital, $agreement, $country, $pincode, $favmonth, $appointment
];

// ✅ Add photo if uploaded
if ($photo) {
    $sql .= ", photo=?";
    $types .= "s";
    $params[] = $photo;
}

// ✅ Add resume if uploaded
if ($resume) {
    $sql .= ", resume=?";
    $types .= "s";
    $params[] = $resume;
}

// ✅ Add password update if provided
if ($passwordSql) {
    $sql .= $passwordSql;
    $types .= $passwordType;
    $params[] = $passwordValue;
}

// ✅ WHERE condition
$sql .= " WHERE id=?";
$types .= "i";
$params[] = $id;

// ✅ Prepare & execute
$stmt = $conn->prepare($sql);
if (!$stmt) exit("Prepare failed: " . $conn->error);

$stmt->bind_param($types, ...$params);

echo $stmt->execute()
    ? "Updated successfully!"
    : "Update failed: " . $stmt->error;
?>
