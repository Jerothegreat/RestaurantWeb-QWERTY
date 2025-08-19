<?php 
    $db_name = 'mysql:host=localhost;dbname=signuptrial';
    $user_name = 'root';
    $user_password = '';
    
    $conn = new PDO($db_name, $user_name, $user_password);
    
    session_start();
    
    $admin_id = $_SESSION['admin_id'];
    
    if(!isset($admin_id)){
       header('location:loginform.php');
    };

    $sql = "SELECT * FROM admin";
    $stmt = $conn->prepare($sql);
    $stmt->execute();
    $admins = $stmt->fetchAll(PDO::FETCH_ASSOC);

    $sql1 = "SELECT * FROM staff";
    $stmt1 = $conn->prepare($sql1);
    $stmt1->execute();
    $staffs = $stmt1->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="./teams.css">
    <link rel="stylesheet" href="https://unicons.iconscout.com/release/v4.0.0/css/line.css">
    <title>Teams</title>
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
                <li><a href=#>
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
            <a href="authorize.php"> <div class="edit-authorization"><button class="edit-button">Edit User Access <i class="uil uil-edit"></i></button></div></a>
            <div class="table-container">
              <div class="role-table">Admins</div>
                <table class="user-table">
                    <thead>
                        <tr>
                            <th>First Name</th>
                            <th>Last Name</th>
                            <th>Email</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php
                            if (empty($admins)) {
                                echo '
                                <tr>
                                    <td colspan="4">NO ACCOUNTS</td>
                                </tr>';
                            } else {
                                foreach ($admins as $admin) {
                                    echo '<tr>
                                        <td>' . htmlspecialchars($admin['FirstName']) . '</td>
                                        <td>' . htmlspecialchars($admin['LastName']) . '</td>
                                        <td>' . htmlspecialchars($admin['EmailAddress']) . '</td>
                                        <td>
                                            <form action="update_profile.php" method="POST" style="display:inline;">
                                                <input type="hidden" name="id" value="' . htmlspecialchars($admin['IDNumber']) . '">
                                                <input type="hidden" name="role" value="admin">
                                                <button type="submit" name="update" class="update-btn">Update</button>
                                            </form>
                                            <form action="update_profile.php" method="POST" style="display:inline;">
                                                <input type="hidden" name="id" value="' . htmlspecialchars($admin['IDNumber']) . '">
                                                <input type="hidden" name="role" value="admin">
                                                <button type="submit" name="delete" class="delete-btn" onclick="return confirm(\'Are you sure you want to delete this account?\');">Delete</button>
                                            </form>
                                        </td>
                                    </tr>';
                                }   
                            } 
                        ?>
                        <!-- Additional rows can be added here -->
                    </tbody>
                </table>

                <div class="role-table">Staffs</div>
                <table class="user-table">
                    <thead>
                        <tr>
                            <th>First Name</th>
                            <th>Last Name</th>
                            <th>Email</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                            if (empty($staffs)) {
                                echo '
                                <tr>
                                    <td colspan="4">NO ACCOUNTS</td>
                                </tr>';
                            } else {
                                foreach ($staffs as $staff) {
                                    echo '<tr>
                                        <td>' . htmlspecialchars($staff['FirstName']) . '</td>
                                        <td>' . htmlspecialchars($staff['LastName']) . '</td>
                                        <td>' . htmlspecialchars($staff['EmailAddress']) . '</td>
                                        <td>
                                            <form action="update_profile.php" method="POST" style="display:inline;">
                                                <input type="hidden" name="id" value="' . htmlspecialchars($staff['IDNumber']) . '">
                                                <input type="hidden" name="role" value="staff">
                                                <button type="submit" name="update" class="update-btn">Update</button>
                                            </form>
                                            <form action="update_profile.php" method="POST" style="display:inline;">
                                                <input type="hidden" name="id" value="' . htmlspecialchars($staff['IDNumber']) . '">
                                                <input type="hidden" name="role" value="staff">
                                                <button type="submit" name="delete" class="delete-btn" onclick="return confirm(\'Are you sure you want to delete this account?\');">Delete</button>
                                            </form>
                                        </td>
                                    </tr>';
                                }   
                            } 
                        ?>
                        <!-- Additional rows can be added here -->
                    </tbody>
                </table>
        </div>
    </section>
<script>
    const toggleButton = document.getElementById('toggle');
    const nav = document.querySelector('nav');

    toggleButton.addEventListener('click', () => {
        nav.classList.toggle('close');
    });
</script>
</body>
</html>
