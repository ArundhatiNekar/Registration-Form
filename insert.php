<?php
require "db.php";

// Required fields
$fullname = trim($_POST['fullname'] ?? '');
$email    = trim($_POST['email'] ?? '');
$phone    = trim($_POST['phone'] ?? '');
$password = $_POST['password'] ?? '';

if ($fullname === '' || $email === '' || $phone === '' || $password === '') {
    exit("Please fill all required fields.");
}

// Optional fields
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

// Handle file uploads
function save_upload($field, $allowed, $prefix) {
    if (!isset($_FILES[$field]) || $_FILES[$field]['error'] !== UPLOAD_ERR_OK) return null;
    
    $name = $_FILES[$field]['name'];
    $ext = strtolower(pathinfo($name, PATHINFO_EXTENSION));
    
    if (!in_array($ext, $allowed)) return null;

    if (!is_dir('uploads')) mkdir('uploads', 0777, true);

    $new = $prefix . '_' . time() . '_' . bin2hex(random_bytes(3)) . '.' . $ext;

    move_uploaded_file($_FILES[$field]['tmp_name'], 'uploads/' . $new);
    
    return 'uploads/' . $new;
}

$photo  = save_upload('photo',  ['jpg','jpeg','png'], 'photo');
$resume = save_upload('resume', ['pdf','doc','docx'], 'resume');

$pass_hash = password_hash($password, PASSWORD_BCRYPT);

// ✅ Correct SQL — 24 values
$sql = "INSERT INTO registrations
(fullname,email,phone,password,age,dob,gender,photo,address,state,resume,
 score,skills,website,color,slot,linkedin,experience,marital,
 agreement,country,pincode,favmonth,appointment)
VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)";

$stmt = $conn->prepare($sql);

if (!$stmt) {
    exit("Prepare failed: " . $conn->error);
}

// ✅ Correct type string — 24 parameters
$types = "ssssissssssisssssisisiss"; 
// Explanation:
// s fullname
// s email
// s phone
// s password
// i age
// s dob
// s gender
// s photo
// s address
// s state
// s resume
// i score
// s skills
// s website
// s color
// s slot
// s linkedin
// i experience
// s marital
// i agreement
// s country
// i pincode
// s favmonth
// s appointment

$stmt->bind_param(
    $types,
    $fullname, $email, $phone, $pass_hash,
    $age, $dob, $gender, $photo, $address, $state, $resume,
    $score, $skills, $website, $color, $slot, $linkedin,
    $experience, $marital, $agreement, $country, $pincode,
    $favmonth, $appointment
);

if ($stmt->execute()) {
    echo "Saved successfully!";
} else {
    echo "Insert failed: " . $stmt->error;
}
?>
