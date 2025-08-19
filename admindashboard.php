<?php
    $db_name = 'mysql:host=localhost;dbname=signuptrial';
    $user_name = 'root';
    $user_password = '';
    $conn = new PDO($db_name, $user_name, $user_password);

    session_start();

    $admin_id = $_SESSION['admin_id'];

    if (!isset($admin_id)){
        header('location:loginform.php');
        exit();
    }

    $current_week = date("W");
    $current_month = date("m");
    $current_year = date("Y");

    $sql = "SELECT item_name, SUM(item_quantity) AS total_quantity
        FROM trans_asc
        WHERE WEEK(trans_date, 1) = :current_week AND YEAR(trans_date) = :current_year
        GROUP BY item_name
        ORDER BY total_quantity DESC
        LIMIT 1";
    $stmt = $conn->prepare($sql);
    $stmt->execute(['current_week' => $current_week, 'current_year' => $current_year]);
    $most_ordered_item = $stmt->fetch(PDO::FETCH_ASSOC);

    $sql1 = "SELECT SUM(item_quantity) AS total_quantity, SUM(item_price * item_quantity) AS total_revenue
        FROM trans_asc
        WHERE WEEK(trans_date, 1) = :current_week AND YEAR(trans_date) = :current_year";
    $stmt1 = $conn->prepare($sql1);
    $stmt1->execute(['current_week' => $current_week, 'current_year' => $current_year]);
    $sales_summary = $stmt1->fetch(PDO::FETCH_ASSOC);

    $sql2 = "SELECT * FROM trans_asc WHERE MONTH(trans_date) = :current_month LIMIT 4";
    $stmt2 = $conn->prepare($sql2);
    $stmt2->execute(['current_month' => $current_month]);
    $result = $stmt2->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="shortcut icon" href=".header/logo.png" type="image/x-icon">
    <!-- CSS -->
    <link rel="stylesheet" href="style.css">
    
    <!-- Iconscout CSS -->
    <link rel="stylesheet" href="https://unicons.iconscout.com/release/v4.0.0/css/line.css">
    
    <title>Admin Dashboard Panel</title>
</head>
<body>
<nav>
    <header>
        <div class="logo-name">
            <div class="logo-image">
                <img src="./images/patchimonpic.jpg" alt="">
            </div>
            <span class="logo_name">Patchimon Ookini</span>
        </div>
    </header>
    
    <div class="menu-items">
        <ul class="nav-links">
            <li><a href="admindashboard.php">
                <i class="uil uil-estate"></i>
                <span class="link-name">Dashboard</span>
            </a></li>
            <li><a href="./booking/upcoming-booking/upcoming-booking.php">
                <i class="uil uil-book-open"></i>
                <span class="link-name">Bookings</span>
            </a></li>
            <li><a href="./CMS/products.php">
                <i class="uil uil-schedule"></i>
                <span class="link-name">Menu</span>
            </a></li>
            <li><a href="./teams/teams.php">
                <i class="uil uil-users-alt"></i>
                <span class="link-name">Teams</span>
            </a></li>
        </ul>
        
        <ul class="logout-mode">
            <li><span class="link-user"><?php echo htmlspecialchars($_SESSION['a_first_name'])?></span></li>
            <li class="mode">
                <a href="logout.php">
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
                <span class="header-greetings">Good Day, <?php echo htmlspecialchars($_SESSION['a_first_name'])?>!</span>
            </div>
        </div>

        <div class="dash-content">
            <div class="overview">
                <div class="title">
                    <span class="text">Dashboard</span>
                </div>
                <div class="flex-container">
                    <div class="box box1 box-medium"> <!-- Add box-medium class -->
                        <span class="text">Bookings</span>
                        <div class="bookings-desc">See the reserved seats from your calendar activity.</div>
                        <div class="bookings-event">
                            <a href="./booking/upcoming-booking/upcoming-booking.php" class="selection-tab-item">Upcoming</a>
                            <a href="./booking/pre-order-booking/preorder_booking.php" class="selection-tab-item">Pre-Order</a>
                            <a href="./booking/past-booking/past-booking.php" class="selection-tab-item">Past</a>
                            <a href="./booking/Transaction-booking/Transaction-booking.php" class="selection-tab-item">Transaction</a>
                        </div>
                    </div>

                    <a href="./teams/teams.php" class="box-link">
                        <div class="box box2 box-large"> <!-- Add box-large class -->
                            <span class="text">Teams</span>
                            <div class="bookings-desc">Manage your users</div>
                            <span class="bookings-title">Users Information</span>
                        </div>
                    </a>

                    <a href="https://mail.google.com/mail/u/3/" class="box-link">
                    <div class="box box3 box-small"> <!-- Add box-small class -->
                        <span class="text">Google Mail</span>
                        <div class="bookings-desc">
                            <span> Check your email!</span>
                            <img class="imgs" src="images/Gmail-Logo.png"></img>
                        </div>
                    </div>
                    </a>

                     <a href="./booking/Transaction-booking/Transaction-booking.php" class="box-link">
                        <div class="box box5 box-small"> <!-- Add box-small class -->
                            <span class="text">Recent Transactions</span>
                            <div class="activity">
                                <div class="activity-data">
                                    <table>
                                        <tr>
                                            <th>Transactions Made</th>
                                        </tr>
                                        <tr>
                                            <th>Name</th>
                                            <th>NOG</th>
                                            <th>Status</th>
                                        </tr>
                                        
                                        <?php
                                            if (empty($result)) {
                                                echo '
                                                <tr>
                                                    <td colspan="3">No Transactions</td>
                                                </tr>';
                                            } else {
                                                foreach ($result as $row) {
                                                echo'
                                                <tr>
                                                    <td>' . htmlspecialchars($row['trans_name']) . '</td>
                                                    <td>' . htmlspecialchars($row['nog']) . '</td>
                                                    <td>Completed
                                                </tr>';
                                                }
                                            }
                                        ?>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </a>
                    
                    <a href="./CMS/products.php" class="box-link">
                        <div class="box box4 box-medium"> <!-- Add box-medium class -->
                            <span class="text">Menu</span>
                            <div class="most"> 
                            <?php 
                            if ($most_ordered_item) {
                                    echo '
                                    <table>
                                        
                                        <tr>
                                            <th colspan="2">BEST SELLER</th>
                                        </tr>
                                        <tr>
                                            <th>Item Ordered</th>
                                            <th>Total Amount Ordered</th>
                                        </tr>
                                        <tr>
                                            <td>' . htmlspecialchars($most_ordered_item['item_name']) . '</td>
                                            <td>' . htmlspecialchars($most_ordered_item['total_quantity']) . '</td>
                                        </tr>
                                    </table>';
                                } else {
                                    echo 'No items found for the current week.';
                                }?>
                            </div>
                        </div>
                    </a>
                    <div class="box box6 box-large"> <!-- Add box-large class -->
                        <span class="text">Total Sales</span>
                        <div class="bookings-desc">
                            <?php 
                                if ($sales_summary) {
                                    echo '
                                    <table>
                                        <tr>
                                            <th colspan="2">OVERALL SALES</th>
                                        </tr>
                                        <tr>
                                            <th>Total Quantity Sold</th>
                                            <th>Total Sales</th>
                                        </tr>
                                        <tr>
                                            <td>' . htmlspecialchars($sales_summary['total_quantity']) . '</td>
                                            <td>' . htmlspecialchars($sales_summary['total_revenue']) . '</td>
                                        </tr>
                                    </table>';
                                } else {
                                    echo 'No sales found for the current week.';
                                }
                            ?>
                        </div>
                    </div>
                </div>
            </div>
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
