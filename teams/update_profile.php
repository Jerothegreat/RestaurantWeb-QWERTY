<?php
$db_name = 'mysql:host=localhost;dbname=signuptrial';
$user_name = 'root';
$user_password = '';

$conn = new PDO($db_name, $user_name, $user_password);

session_start();

$admin_id = $_SESSION['admin_id'];

if(!isset($admin_id)){
    header('location:./loginform.php');
}

if (isset($_POST['delete'])) {
    $id = $_POST['id'];
    $role = $_POST['role'];
    $table = $role == 'admin' ? 'admin' : 'staff';

    $sql = "DELETE FROM $table WHERE IDNumber = :id";
    $stmt = $conn->prepare($sql);
    $stmt->bindParam(':id', $id);
    if ($stmt->execute()) {
        header('location:teams.php');
        exit();
    }
}

if (isset($_POST['submit'])) {
    $id = $_POST['id'];
    $role = $_POST['role'];
    $firstname = filter_var($_POST['first_name'], FILTER_SANITIZE_STRING);
    $lastname = filter_var($_POST['last_name'], FILTER_SANITIZE_STRING);
    $email = filter_var($_POST['email'], FILTER_SANITIZE_EMAIL);
    $new_pass = filter_var($_POST['new_pass'], FILTER_SANITIZE_STRING);
    $confirm_pass = filter_var($_POST['confirm_pass'], FILTER_SANITIZE_STRING);
    $table = $role == 'admin' ? 'admin' : 'staff';

    // Update first name
    if (!empty($firstname)) {
        $update_firstname = $conn->prepare("UPDATE $table SET FirstName = :firstname WHERE IDNumber = :id");
        $update_firstname->bindParam(':firstname', $firstname);
        $update_firstname->bindParam(':id', $id);
        $update_firstname->execute();
    }

    // Update last name
    if (!empty($lastname)) {
        $update_lastname = $conn->prepare("UPDATE $table SET LastName = :lastname WHERE IDNumber = :id");
        $update_lastname->bindParam(':lastname', $lastname);
        $update_lastname->bindParam(':id', $id);
        $update_lastname->execute();
    }

    // Update email address
    if (!empty($email)) {
        $select_email = $conn->prepare("SELECT * FROM $table WHERE EmailAddress = :email AND IDNumber != :id");
        $select_email->bindParam(':email', $email);
        $select_email->bindParam(':id', $id);
        $select_email->execute();
        if ($select_email->rowCount() > 0) {
            $message[] = 'Email already taken!';
        } else {
            $update_email = $conn->prepare("UPDATE $table SET EmailAddress = :email WHERE IDNumber = :id");
            $update_email->bindParam(':email', $email);
            $update_email->bindParam(':id', $id);
            $update_email->execute();
        }
    }

    // Update password
    // Update password
if (!empty($new_pass) && !empty($confirm_pass)) {
   if ($new_pass != $confirm_pass) {
       $message[] = 'Confirm password does not match!';
   } else {
       $update_pass = $conn->prepare("UPDATE $table SET Password = :new_pass WHERE IDNumber = :id");
       $update_pass->bindParam(':new_pass', $new_pass);
       $update_pass->bindParam(':id', $id);
       $update_pass->execute();
       $message[] = 'Password updated successfully!';
   }
}

    // Show messages
    if (isset($message)) {
        foreach ($message as $msg) {
            echo "<p>$msg</p>";
        }
    }

    header('location:teams.php');
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profile Update</title>
    <!-- Font Awesome CDN link -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.1/css/all.min.css">
    <!-- Custom CSS file link -->
    <link rel="stylesheet" href="./update_profile.css">
    <link rel="stylesheet" href="https://unicons.iconscout.com/release/v4.0.0/css/line.css">
</head>
<body>
    <nav>
        <div class="logo-name">
            <div class="logo-image">
               <img src="../images/patchimonpic.jpg" alt="">
            </div>
            <span class="logo_name">Patchimon Ookini</span>
        </div>
        <div class="menu-items">
        <ul class="nav-links">
                <li><a href="../admindashboard.php">
                    <i class="uil uil-estate"></i>
                    <span class="link-name">Dashboard</span>
                </a></li>
                <li><a href="../booking/upcoming-booking/upcoming-booking.php">
                    <i class="uil uil-book-open"></i>
                    <span class="link-name">Bookings</span>
                </a></li>
                <li><a href="../CMS/products.php">
                    <i class="uil uil-schedule"></i>
                    <span class="link-name">Menu</span>
                </a></li>
                <li><a href=teams.php>
                    <i class="uil uil-users-alt"></i>
                    <span class="link-name">Teams</span>
                </a></li>
            </ul>
            
            <ul class="logout-mode">
                <li>
                    <span class="link-user"><?php echo htmlspecialchars($_SESSION['a_first_name']); ?></span>
                </li>
                <li class="mode">
                    <a href="#">
                        <i class="uil uil-signout"></i>
                    <span class="link-name">Log Out</span>
                </a>
            </li>
            </ul>
        </div>
    </nav>
    <section class="dashboard">
        <div class="top">
            
            <div class="header">
            <i class="uil uil-angle-right toggle" id="toggle"></i>
                <span class="header-greetings">Good Day, <?php echo htmlspecialchars($_SESSION['a_first_name']); ?>!</span>
            </div>
        </div>
        <div class="dash-content">
            <div class="title">
                <span class="text">User Information</span>
            </div>
<div class="form-wrapper">
<section class="form-container">
    <form action="" method="POST">
        <h3>Update Profile</h3>
        <input type="hidden" name="id" value="<?php echo $_POST['id']; ?>">
        <input type="hidden" name="role" value="<?php echo $_POST['role']; ?>">
        <input type="text" name="first_name" maxlength="20" placeholder="Enter your first name" class="box">
        <input type="text" name="last_name" maxlength="20" placeholder="Enter your last name" class="box">
        <input type="email" name="email" maxlength="50" placeholder="Enter your email address" class="box">
        <input type="password" name="new_pass" maxlength="20" placeholder="Enter your new password" class="box">
        <input type="password" name="confirm_pass" maxlength="20" placeholder="Confirm your new password" class="box">
        <input type="submit" value="Update Now" name="submit" class="btn">
    </form>
    <div class="edit-authorization">
    <a href="teams.php" class="edit-button">See User Accounts <i class="uil uil-users-alt"></i></a>
</div>
</section>
</div>
</div>
</div>
</section>
<!-- Custom JS file link -->
<script src="../js/admin_script.js"></script>
<script>
    const toggleButton = document.getElementById('toggle');
    const nav = document.querySelector('nav');

    toggleButton.addEventListener('click', () => {
        nav.classList.toggle('close');
    });
</script>
</body>
</html>
