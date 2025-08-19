<?php
    $db_name = 'mysql:host=localhost;dbname=signuptrial';
    $user_name = 'root';
    $user_password = '';
    $conn = new PDO($db_name, $user_name, $user_password);

    session_start();

    $admin_id = $_SESSION['admin_id'];

    if (!isset($admin_id)) {
        header('location:loginform.php');
        exit();
    }

    $current_year = date("Y");
    $current_month = date("m");

    // Fetch current month reservations
    $sql = "SELECT * FROM r_asc WHERE MONTH(reservation_date) = :current_month";
    $stmt = $conn->prepare($sql);
    $stmt->execute(['current_month' => $current_month]);
    $result = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // Determine next month and year
    if ($current_month == 12) {
        $next_month = 1;
        $next_year = $current_year + 1;
    } else {
        $next_month = $current_month + 1;
        $next_year = $current_year;
    }
    $next_month = str_pad($next_month, 2, "0", STR_PAD_LEFT);

    // Fetch next month reservations
    $sql1 = "SELECT * FROM r_asc WHERE YEAR(reservation_date) = :next_year AND MONTH(reservation_date) = :next_month";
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
    <link rel="stylesheet" href="upcomingbookstyle.css">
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
                    <span class="selection-tab-item active"><a href="../upcoming-booking/upcoming-booking.php">Upcoming</a></span>
                    <span class="selection-tab-item"><a href="../pre-order-booking/preorder_booking.php">Pre-Order</a></span>
                    <span class="selection-tab-item"><a href="../past-booking/past-booking.php">Past</a></span>
                    <span class="selection-tab-item"><a href="../Transaction-booking/Transaction-booking.php">Transaction</a></span>
                </div>

                <div class="cur-month">
                    <?php
                        $current_month = date('F');
                        echo $current_month;
                    ?>
                </div>

                <div class="boxes">
                    <?php
                        if (empty($result)) {
                            echo '<div class="table-wrapper">
                                <table>
                                    <tr><td colspan="9">No bookings returned</td></tr>
                                </table>
                            </div>';
                        } else {
                            foreach ($result as $row) {
                                $day_of_week = date("l", strtotime($row['reservation_date']));
                                $day = date("j", strtotime($row['reservation_date']));
                                echo '
                                <div class="table-wrapper">
                                    <table>
                                        <thead>
                                            <tr>
                                                <th>Order</th>
                                                <th>Date</th>
                                                <th>Details</th>
                                                <th>Guests</th>
                                                <th>Message</th>
                                                <th></th>
                                                <th>Actions</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr>
                                                <td>' . $row['reservation_id'] . '</td>
                                                <td class="date">
                                                <div class="date-day-wrapper"><span class="day">' . $day . '</span>' . $day_of_week . ' </div>
                                                </td>
                                                <td>
                                                    <div class="time-icon-wrapper">
                                                        <i class="uil uil-clock"></i>
                                                        <span class="time">' . $row['reservation_time'] . '</span>
                                                    </div>
                                                    <div class="name-icon-wrapper">
                                                        <i class="uil uil-book-reader"></i>
                                                        <span class="name">' . $row['reservation_name'] . '</span>
                                                    </div>
                                                </td>
                                                <td>(' . $row['number_of_guests'] . ')</td>
                                                <td>' . $row['message'] . '</td>
                                                <td></td>
                                                <td>
                                                    <a href="../upcoming.php?action=submit&id=' . $row['reservation_id'] . '&date=' . $row['reservation_date'] . '&time=' . $row['reservation_time'] . '&name=' . $row['reservation_name'] . '&guests=' . $row['number_of_guests'] . '&message=' . $row['message'] . '" class="preorder"><i class="uil uil-shopping-cart"></i> Pre-Order</a>
                                                    <a href="../upcoming.php?action=delete&id=' . $row['reservation_id'] . '" class="cancel_order"><i class="uil uil-x"></i> Cancel Booking</a>
                                                </td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                                <br/>';
                            }
                        }
                    ?>
                </div>
                
                <div class="next-month">
                    <?php
                        $next_month = date('F', strtotime('first day of next month'));
                        echo $next_month;
                    ?>
                </div>
                <div class="boxes">
                    <?php
                        if (empty($next_month_result)) {
                            echo '<div class="table-wrapper">
                                <table>
                                    <tr><td colspan="9">No bookings returned</td></tr>
                                </table>
                            </div>';
                        } else {
                            foreach ($next_month_result as $row) {
                                $day_of_week = date("l", strtotime($row['reservation_date']));
                                $day = date("j", strtotime($row['reservation_date']));
                                echo '
                                <div class="table-wrapper">
                                    <table>
                                        <thead>
                                            <tr>
                                                <th>Order</th>
                                                <th>Date</th>
                                                <th>Details</th>
                                                <th>Guests</th>
                                                <th>Message</th>
                                                <th></th>
                                                <th>Actions</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr>
                                                <td>' . $row['reservation_id'] . '</td>
                                                <td class="date">
                                                <div class="date-day-wrapper"><span class="day">' . $day . '</span>' . $day_of_week . ' </div>
                                                </td>
                                                <td>
                                                    <div class="time-icon-wrapper">
                                                        <i class="uil uil-clock"></i>
                                                        <span class="time">' . $row['reservation_time'] . '</span>
                                                    </div>
                                                    <div class="name-icon-wrapper">
                                                        <i class="uil uil-book-reader"></i>
                                                        <span class="name">' . $row['reservation_name'] . '</span>
                                                    </div>
                                                </td>
                                                <td>(' . $row['number_of_guests'] . ')</td>
                                                <td>' . $row['message'] . '</td>
                                                <td></td>
                                                <td>
                                                    <a href="../upcoming.php?action=submit&id=' . $row['reservation_id'] . '&date=' . $row['reservation_date'] . '&time=' . $row['reservation_time'] . '&name=' . $row['reservation_name'] . '&guests=' . $row['number_of_guests'] . '&message=' . $row['message'] . '" class="preorder"><i class="uil uil-shopping-cart"></i> Pre-Order</a>
                                                    <a href="../upcoming.php?action=delete&id=' . $row['reservation_id'] . '" class="cancel_order"><i class="uil uil-x"></i> Cancel Booking</a>
                                                </td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                                <br/>';
                            }
                        }
                    ?>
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

    $(document).ready(function() {
    // Function to check for new reservations
    function checkForNewReservations() {
        $.ajax({
            url: '', // PHP script to check for new reservations
            type: 'GET',
            dataType: 'json',
            success: function(response) {
                if (response.newData === true) {
                    // New data is available, reload the page
                    location.reload();
                } else {
                    // No new data yet, continue polling
                    setTimeout(checkForNewReservations, 5000); // Poll every 5 seconds (adjust as needed)
                }
            },
            error: function(xhr, status, error) {
                console.error('AJAX Error: ' + status + error);
                // Retry after some time on error
                setTimeout(checkForNewReservations, 5000); // Poll every 5 seconds (adjust as needed)
            }
        });
    }

    // Start checking for new reservations
    checkForNewReservations();
});
    </script>

</body>
</html>
