<?php
require "db.php";

$sql = "SELECT * FROM registrations ORDER BY id DESC";
$res = $conn->query($sql);

if (!$res) {
    echo "Error fetching data: " . $conn->error;
    exit();
}

echo '<table>
<thead>
<tr>
<th>ID</th>
<th>Name</th>
<th>Email</th>
<th>Phone</th>
<th>Score</th>
<th>Agreement</th>
<th>Created</th>
<th>Actions</th>
</tr>
</thead>
<tbody>';

if ($res->num_rows === 0) {
    echo "<tr><td colspan='8' style='text-align:center;'>No records found</td></tr>";
}

while ($r = $res->fetch_assoc()) {

    // ✅ Replace null with empty
    foreach ($r as $key => $val) {
        if ($val === null) $r[$key] = "";
    }

    // ✅ Encode entire row for edit button
    $json = json_encode($r, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    $safeJson = htmlspecialchars($json, ENT_QUOTES, 'UTF-8');

    // ✅ Visible fields
    $id        = $r['id'];
    $name      = htmlspecialchars($r['fullname'], ENT_QUOTES, 'UTF-8');
    $email     = htmlspecialchars($r['email'], ENT_QUOTES, 'UTF-8');
    $phone     = htmlspecialchars($r['phone'], ENT_QUOTES, 'UTF-8');
    $score     = ($r['score'] === "" ? "-" : $r['score']);
    $agreement = ($r['agreement'] ? "Yes" : "No");
    $created   = htmlspecialchars($r['created_at'], ENT_QUOTES, 'UTF-8');

    echo "
    <tr data-row='$safeJson'>
        <td>$id</td>
        <td>$name</td>
        <td>$email</td>
        <td>$phone</td>
        <td>$score</td>
        <td><span class='badge'>$agreement</span></td>
        <td>$created</td>
        <td class='row-actions'>
            <button class='btn-edit'>Edit</button>
            <button class='btn-del' data-id='$id'>Delete</button>
        </td>
    </tr>
    ";
}

echo '</tbody></table>';
?>
