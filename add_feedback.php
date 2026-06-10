<?php
include 'connect.php';

$name = trim($_POST['name']);
$phone = trim($_POST['phone']);
$file = $_FILES['file'];

$file_path = null;

if ($file['error'] === UPLOAD_ERR_OK) {
    $ext = pathinfo($file['name'], PATHINFO_EXTENSION);
    $allowed = ['jpg', 'jpeg', 'png'];
    if (in_array(strtolower($ext), $allowed)) {
        $new_name = uniqid() . '.' . $ext;
        $upload_dir = __DIR__ . '/uploads/';
        if (!is_dir($upload_dir)) mkdir($upload_dir, 0777, true);
        if (move_uploaded_file($file['tmp_name'], $upload_dir . $new_name)) {
            $file_path = 'uploads/' . $new_name;
        }
    }
}

$stmt = $link->prepare("INSERT INTO feedback (name, phone, file_path) VALUES (?, ?, ?)");
$stmt->bind_param("sss", $name, $phone, $file_path);
$stmt->execute();
$stmt->close();

header('Location: answer.php');
exit;
?>