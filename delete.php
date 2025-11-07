<?php
require "db.php";

// ✅ Validate ID
if (!isset($_POST['id']) || !ctype_digit($_POST['id'])) {
    exit("Invalid request.");
}

$id = (int) $_POST['id'];

if ($id <= 0) {
    exit("Invalid ID.");
}

// ✅ Prepare delete query
$stmt = $conn->prepare("DELETE FROM registrations WHERE id = ?");
if (!$stmt) {
    exit("Query preparation failed: " . $conn->error);
}

$stmt->bind_param("i", $id);

// ✅ Execute delete
if ($stmt->execute()) {

    // Row actually deleted?
    if ($stmt->affected_rows > 0) {
        echo "Deleted successfully!";
    } else {
        echo "No record found with that ID.";
    }

} else {
    echo "Delete failed: " . $stmt->error;
}
?>
