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
    $sql = "SELECT * FROM req_account";
    $stmt = $conn->prepare($sql);
    $stmt->execute();

    $result = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="./teams.css">
    <link rel="stylesheet" href="https://unicons.iconscout.com/release/v4.0.0/css/line.css">
    <title>Authorization</title>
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
                <li><a href="#">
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
                <span class="header-greetings">Good Morning, <?php echo htmlspecialchars($_SESSION['a_first_name']); ?>!</span>
            </div>
        </div>
        <div class="dash-content">
            <div class="title">
                <span class="text">User Information</span>
            </div>
            <a href="teams.php">
                <div class="edit-authorization">
                    <button class="edit-button">Edit User Information<i class="uil uil-edit"></i></button>
                </div>
            </a>
            <table id="authorize-users">
                <thead class="table-head">
                    <tr class="table-row">
                        <th class="table-header">Request ID</th>
                        <th class="table-header">First Name</th>
                        <th class="table-header">Last Name</th>
                        <th class="table-header">Email Address</th>
                        <th class="table-header">Password</th>
                        <th class="table-header">Registration Date</th>
                        <th colspan="2" class="table-header">Action</th>
                    </tr>
                </thead>
                <tbody class="table-body">
                    <?php
                    if (empty($result)) {
                        echo '<tr><td colspan="8">No Accounts Returned</td></tr>';
                    } else {
                        foreach ($result as $row) {
                            echo "<tr class='table-row'>
                                    <td class='table-data'>{$row['IDNumber']}</td>
                                    <td class='table-data'>{$row['FirstName']}</td>
                                    <td class='table-data'>{$row['LastName']}</td>
                                    <td class='table-data'>{$row['EmailAddress']}</td>
                                    <td class='table-data'>{$row['Password']}</td>
                                    <td class='table-data'>{$row['Date_Requested']}</td>
                                    <td class='table-data'><a class='submit-button' href='final_authorize.php?action=submit&id={$row['IDNumber']}&fname={$row['FirstName']}&lname={$row['LastName']}&email={$row['EmailAddress']}&password={$row['Password']}&date={$row['Date_Requested']}'>Submit</a></td>
                                    <td class='table-data'><a class='delete-button' href='final_authorize.php?action=delete&id={$row['IDNumber']}'>Delete</a></td>
                                </tr>\n";
                        }
                    }
                    // Close the database connection
                    $conn = null;
                    ?>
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