<?php
require_once dirname(__DIR__) . '/includes/db.php';

session_start();

if (!isset($_SESSION['admin_id'])) {
    header('location:../auth/loginform.php');
    exit();
}

$conn = db_connect();

$current_week = date("W");
$current_month = date("m");
$current_year = date("Y");

$stmt = $conn->prepare("SELECT item_name, SUM(item_quantity) AS total_quantity
    FROM trans_asc
    WHERE WEEK(trans_date, 1) = :current_week AND YEAR(trans_date) = :current_year
    GROUP BY item_name ORDER BY total_quantity DESC LIMIT 1");
$stmt->execute(['current_week' => $current_week, 'current_year' => $current_year]);
$most_ordered_item = $stmt->fetch(PDO::FETCH_ASSOC);

$stmt1 = $conn->prepare("SELECT SUM(item_quantity) AS total_quantity, SUM(item_price * item_quantity) AS total_revenue
    FROM trans_asc
    WHERE WEEK(trans_date, 1) = :current_week AND YEAR(trans_date) = :current_year");
$stmt1->execute(['current_week' => $current_week, 'current_year' => $current_year]);
$sales_summary = $stmt1->fetch(PDO::FETCH_ASSOC);

$stmt2 = $conn->prepare("SELECT * FROM trans_asc WHERE MONTH(trans_date) = :current_month LIMIT 4");
$stmt2->execute(['current_month' => $current_month]);
$result = $stmt2->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="shortcut icon" href="../assets/images/logo.png" type="image/x-icon">
    <link rel="stylesheet" href="../assets/css/admin.css">
    <link rel="stylesheet" href="https://unicons.iconscout.com/release/v4.0.0/css/line.css">
    <title>Admin Dashboard | <?php echo RESTAURANT_NAME; ?></title>
</head>
<body>
<nav>
    <header>
        <div class="logo-name">
            <div class="logo-image">
                <img src="../assets/images/logo.png" alt="">
            </div>
            <span class="logo_name"><?php echo RESTAURANT_NAME; ?></span>
        </div>
    </header>
    <div class="menu-items">
        <ul class="nav-links">
            <li><a href="dashboard.php">
                <i class="uil uil-estate"></i>
                <span class="link-name">Dashboard</span>
            </a></li>
            <li><a href="../booking/upcoming.php">
                <i class="uil uil-book-open"></i>
                <span class="link-name">Bookings</span>
            </a></li>
            <li><a href="products.php">
                <i class="uil uil-schedule"></i>
                <span class="link-name">Menu</span>
            </a></li>
            <li><a href="../teams/teams.php">
                <i class="uil uil-users-alt"></i>
                <span class="link-name">Teams</span>
            </a></li>
        </ul>
        <ul class="logout-mode">
            <li><span class="link-user"><?php echo htmlspecialchars($_SESSION['a_first_name']); ?></span></li>
            <li class="mode">
                <a href="../logout.php">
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
        <div class="overview">
            <div class="title"><span class="text">Dashboard</span></div>
            <div class="flex-container">
                <div class="box box1 box-medium">
                    <span class="text">Bookings</span>
                    <div class="bookings-desc">See the reserved seats from your calendar activity.</div>
                    <div class="bookings-event">
                        <a href="../booking/upcoming.php" class="selection-tab-item">Upcoming</a>
                        <a href="../booking/preorder.php" class="selection-tab-item">Pre-Order</a>
                        <a href="../booking/past.php" class="selection-tab-item">Past</a>
                        <a href="../booking/transactions.php" class="selection-tab-item">Transaction</a>
                    </div>
                </div>

                <a href="../teams/teams.php" class="box-link">
                    <div class="box box2 box-large">
                        <span class="text">Teams</span>
                        <div class="bookings-desc">Manage your users</div>
                        <span class="bookings-title">Users Information</span>
                    </div>
                </a>

                <a href="../booking/transactions.php" class="box-link">
                    <div class="box box5 box-small">
                        <span class="text">Recent Transactions</span>
                        <div class="activity">
                            <div class="activity-data">
                                <table>
                                    <tr><th>Transactions Made</th></tr>
                                    <tr><th>Name</th><th>NOG</th><th>Status</th></tr>
                                    <?php if (empty($result)): ?>
                                    <tr><td colspan="3">No Transactions</td></tr>
                                    <?php else: foreach ($result as $row): ?>
                                    <tr>
                                        <td><?php echo htmlspecialchars($row['trans_name']); ?></td>
                                        <td><?php echo htmlspecialchars($row['nog']); ?></td>
                                        <td>Completed</td>
                                    </tr>
                                    <?php endforeach; endif; ?>
                                </table>
                            </div>
                        </div>
                    </div>
                </a>

                <a href="products.php" class="box-link">
                    <div class="box box4 box-medium">
                        <span class="text">Menu</span>
                        <div class="most">
                            <?php if ($most_ordered_item): ?>
                            <table>
                                <tr><th colspan="2">BEST SELLER</th></tr>
                                <tr><th>Item Ordered</th><th>Total Amount Ordered</th></tr>
                                <tr>
                                    <td><?php echo htmlspecialchars($most_ordered_item['item_name']); ?></td>
                                    <td><?php echo htmlspecialchars($most_ordered_item['total_quantity']); ?></td>
                                </tr>
                            </table>
                            <?php else: echo 'No items found for the current week.'; endif; ?>
                        </div>
                    </div>
                </a>

                <div class="box box6 box-large">
                    <span class="text">Total Sales</span>
                    <div class="bookings-desc">
                        <?php if ($sales_summary): ?>
                        <table>
                            <tr><th colspan="2">OVERALL SALES</th></tr>
                            <tr><th>Total Quantity Sold</th><th>Total Sales</th></tr>
                            <tr>
                                <td><?php echo htmlspecialchars($sales_summary['total_quantity']); ?></td>
                                <td><?php echo htmlspecialchars($sales_summary['total_revenue']); ?></td>
                            </tr>
                        </table>
                        <?php else: echo 'No sales found for the current week.'; endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<script>
document.getElementById('toggle').addEventListener('click', () => {
    document.querySelector('nav').classList.toggle('close');
});
</script>
</body>
</html>
