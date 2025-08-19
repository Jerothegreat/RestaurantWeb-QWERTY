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

    $current_year = date("Y");
    $current_month = date("m");
   
    $sql = "SELECT * FROM trans_asc WHERE MONTH(trans_date) = :current_month";
    $stmt = $conn->prepare($sql);
    $stmt->execute(['current_month' => $current_month]);
    $result = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    if ($current_month == 12) {
       $next_month = 1;
       $next_year = $current_year + 1;
    } else {
       $next_month = $current_month + 1;
       $next_year = $current_year;
    }
    $next_month = str_pad($next_month, 2, "0", STR_PAD_LEFT);
    
    $sql1 = "SELECT * FROM trans_asc WHERE YEAR(trans_date) = :next_year AND MONTH(trans_date) = :next_month";
    $stmt1 = $conn->prepare($sql1);
    $stmt1->execute(['next_year' => $next_year, 'next_month' => $next_month]);
    $next_month_result = $stmt1->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="transactionbookstyle.css">
    <link rel="stylesheet" href="https://unicons.iconscout.com/release/v4.0.0/css/line.css">
    <title>Admin Dashboard Panel</title>
</head>
<body>
<nav>
        <header>
        <div class="logo-name">
            <div class="logo-image">
            <img src="../../images/patchimonpic.jpg" alt="">
            </div>
            <span class="logo_name">Patchimon Ookini</span>
        </div>
        </header>
        <div class="menu-items">
            <ul class="nav-links">
                <li><a href="../../admindashboard.php">
                    <i class="uil uil-estate"></i>
                    <span class="link-name">Dashboard</span>
                </a></li>
                <li><a href="./upcoming-booking.php">
                    <i class="uil uil-book-open"></i>
                    <span class="link-name">Bookings</span>
                </a></li>
                <li><a href="../../CMS/products.php">
                    <i class="uil uil-schedule"></i>
                    <span class="link-name">Menu</span>
                </a></li>
                <li><a href="../../teams/teams.php">
                    <i class="uil uil-users-alt"></i>
                    <span class="link-name">Teams</span>
                </a></li>
            </ul>
            <ul class="logout-mode">
                <li>
                    <span class="link-user"><?php echo htmlspecialchars($_SESSION['a_first_name'])?></span>
                </li>
                <li class="mode">
                    <a href="../../logout.php">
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
                    <span class="text">Bookings</span>
                </div>
                <div class="bookings-desc">See the reserved seats from your bookings activity.</div>

                <div class="bookings-event">
                    <span class="selection-tab-item"><a href="../upcoming-booking/upcoming-booking.php">Upcoming</a></span>
                    <span class="selection-tab-item"><a href="../pre-order-booking/preorder_booking.php">Pre-Order</a></span>
                    <span class="selection-tab-item"><a href="../past-booking/past-booking.php">Past</a></span>
                    <span class="selection-tab-item active"><a href="../Transaction-booking/Transaction-booking.php">Transaction</a></span>
                </div>

                <div class="boxes">
                    <?php
                        if (empty($result)) {
                            echo '<div class="table-wrapper">
                                <table>
                                    <tr><td colspan="9">No transactions returned</td></tr>
                                    <tr><th colspan="9">Transaction details</th></tr>
                                </table>
                                    </div>';
                                } else {
                                    $grouped_results = [];
                                    foreach ($result as $row) {
                                        $grouped_results[$row['trans_id']][] = $row;
                                    }

                                    foreach ($grouped_results as $trans_id => $rows) {
                                        $first_row = $rows[0];
                                        $day_of_week = date("l", strtotime($first_row['trans_date']));
                                        $day = date("j", strtotime($first_row['trans_date']));
                                    echo '
                                    <div class="table-wrapper">
                                        <table>
                                            <thead>
                                                <tr>
                                                    <th>Order ID</th>
                                                    <th>Date</th>
                                                    <th>Time & Name</th>
                                                    <th>Guests</th>
                                                    <th>Message</th>
                                                    <th></th>
                                                    <th>Status</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                    <tr>
                                                        <td>' . $first_row['trans_id'] . '</td>
                                                        <td class="date"><span class="day">' . $day . '</span>' . $day_of_week . '</td>
                                                        <td>
                                                            <div class="time-icon-wrapper">
                                                                <i class="uil uil-clock"></i>
                                                                <span class="time">' . $first_row['trans_time'] . '</span>
                                                            </div>
                                                            <div class="name-icon-wrapper">
                                                                <i class="uil uil-book-reader"></i>
                                                                <span class="name">' . $first_row['trans_name'] . '</span>
                                                            </div>
                                                        </td>
                                                        <td>(' . $first_row['nog'] . ')</td>
                                                        <td>' . $first_row['message'] . '</td>
                                                        <td></td>
                                                        <td>
                                                            <a href="#" class="done_order"><i class="uil uil-check"></i> Completed</a>
                                                        </td>
                                                    </tr>
                                        
                                                <tr class="preorder-details">
                                                    <th colspan="7">Transaction details</th>
                                                </tr>
                                                <tr>
                                                    <td colspan="2">Meal</td>
                                                    <td colspan="2">Food Name</td>
                                                    <td colspan="1">Quantity</td>
                                                    <td colspan="1">Item Price</td>
                                                    <td colspan="1">Total Price<td?
                                                </tr>';
                                                foreach ($rows as $row) {
                                                    echo '
                                                    <tr>
                                                        <td colspan="2">' . $row['item_category'] . '</td>
                                                        <td colspan="2">' . $row['item_name'] . '</td>
                                                        <td>' . $row['item_quantity'] . '</td>
                                                        <td>' . $row['item_price'] . '</td>
                                                        <td>' . $row['total_price'] . '</td>
                                                    </tr>';
                                                }
                                                echo '
                                                        </tbody>
                                                    </table>
                                                </div>
                                                <br/>';
                                }
                            }
                            ?>
                </div>               
        </div>
    </section>

    <script type="text/javascript">
        let initialCount = 0;

        function checkForNewData() {
            const xhttp = new XMLHttpRequest();
            xhttp.onload = function() {
                const response = JSON.parse(this.responseText);
                const newCount = response.count;

                if (initialCount !== 0 && newCount > initialCount) {
                    // New data detected, reload the page
                    location.reload();
                }

                initialCount = newCount;
            }
            xhttp.open("GET", "../check_new_data.php", true); // Go up one level to parent directory
            xhttp.send();
        }

        // Check for new data every 10 seconds
        setInterval(checkForNewData, 10000);

        // Initial check to set the initial count
        checkForNewData();
    </script>

<script>
    const toggleButton = document.getElementById('toggle');
    const nav = document.querySelector('nav');

    toggleButton.addEventListener('click', () => {
        nav.classList.toggle('close');
    });
    </script>
</body>
</html>