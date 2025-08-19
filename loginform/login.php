<?php
session_start();

$db_name = 'mysql:host=localhost;dbname=signuptrial';
$user_name = 'root';
$user_password = '';

$conn = new PDO($db_name, $user_name, $user_password);

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST['email'];
    $email = filter_var($email, FILTER_SANITIZE_STRING);
    $password = $_POST['password'];
    $password = filter_var($password, FILTER_SANITIZE_STRING);

    $select_admin = $conn->prepare("SELECT * FROM admin WHERE EmailAddress= ? AND Password= ?");
    $select_admin->execute([$email, $password]);

    if ($select_admin->rowCount() > 0) {
        $fetch_admin_id = $select_admin->fetch(PDO::FETCH_ASSOC);
        $_SESSION['admin_id'] = $fetch_admin_id['IDNumber'];
        $_SESSION['a_first_name'] = $fetch_admin_id['FirstName'];
        header("location:../admindashboard.php");
        exit;
    }

    $select_staff = $conn->prepare("SELECT * FROM staff WHERE EmailAddress= ? AND Password= ?");
    $select_staff->execute([$email, $password]);

    if ($select_staff->rowCount() > 0) {
        $fetch_staff_id = $select_staff->fetch(PDO::FETCH_ASSOC);
        $_SESSION['staff_id'] = $fetch_staff_id['IDNumber'];
        $_SESSION['s_first_name'] = $fetch_staff_id['FirstName'];
        header("location:../../staff/staffdashboard.php");
        exit;
    } else {
        echo "<script>
            alert('Invalid email or password');
            window.location.href = 'logintrial.php';
        </script>";
    }
}
?>