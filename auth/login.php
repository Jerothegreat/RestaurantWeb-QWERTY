<?php
session_start();
require_once dirname(__DIR__) . '/includes/db.php';

$conn = db_connect();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email    = filter_var($_POST['email'], FILTER_SANITIZE_EMAIL);
    $password = $_POST['password'];

    $stmt = $conn->prepare("SELECT * FROM admin WHERE EmailAddress = ?");
    $stmt->execute([$email]);
    if ($stmt->rowCount() > 0) {
        $admin = $stmt->fetch(PDO::FETCH_ASSOC);
        if ($password === $admin['Password']) {
            $_SESSION['admin_id']    = $admin['IDNumber'];
            $_SESSION['a_first_name'] = $admin['FirstName'];
            header("location:../admin/dashboard.php");
            exit;
        }
    }

    $stmt = $conn->prepare("SELECT * FROM staff WHERE EmailAddress = ?");
    $stmt->execute([$email]);
    if ($stmt->rowCount() > 0) {
        $staff = $stmt->fetch(PDO::FETCH_ASSOC);
        if ($password === $staff['Password']) {
            $_SESSION['staff_id']    = $staff['IDNumber'];
            $_SESSION['s_first_name'] = $staff['FirstName'];
            header("location:../staff/staffdashboard.php");
            exit;
        }
    }

    echo "<script>alert('Invalid email or password'); window.location.href = 'loginform.php';</script>";
}
?>
