<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "signuptrial";

$conn = mysqli_connect($servername, $username, $password, $dbname);
    
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

if ($_SERVER["REQUEST_METHOD"] == "GET") {
    $ID1 = $_GET['id1'];
    $ID = $_GET['id'];
    $action = $_GET['action'];

    if ($action == 'submit') {
        $date = $_GET['date'];
        $time = $_GET['time'];
        $name = $_GET['name'];
        $guests = $_GET['guests'];
        $message = $_GET['message'];
        $item_category = $_GET['item_category'];
        $status = "Completed";

        $sql = "INSERT INTO past_tb (past_name, nog, past_date, past_time, message, reservation_id, item_category, status) 
                VALUES ('$name', '$guests', '$date', '$time', '$message', '$ID', '$item_category', '$status')";
        if (mysqli_query($conn, $sql)) {
            if (!empty($ID1)) {
                $sql1 = "DELETE FROM pre_order WHERE preorder_id = '$ID1'";
                if (mysqli_query($conn, $sql1)) {
                    echo "<script>
                    alert('Reservation succesfully preordered!')
                    window.location.href = './pre-order-booking/preorder_booking.php';
                  </script>";
                } else {
                    echo "Error deleting record from request_account: " . mysqli_error($conn);
                }
            }
        } else {
            echo "Error: " . $sql . "<br>" . mysqli_error($conn);
        }
    } elseif ($action == 'delete') {
        $date = $_GET['date'];
        $time = $_GET['time'];
        $name = $_GET['name'];
        $guests = $_GET['guests'];
        $message = $_GET['message'];
        $item_category = $_GET['item_category'];
        $status = "Cancelled";

        $sql = "INSERT INTO past_tb (past_name, nog, past_date, past_time, message, reservation_id, item_category, status) 
                VALUES ('$name', '$guests', '$date', '$time', '$message', '$ID', '$item_category', '$status')";
        if (mysqli_query($conn, $sql)) {
            if (!empty($ID1)) {
                $sql1 = "DELETE FROM pre_order WHERE preorder_id = '$ID1'";
                if (mysqli_query($conn, $sql1)) {
                    echo "<script>
                    alert('Reservation has been cancelled.')
                    window.location.href = './pre-order-booking/preorder_booking.php';
                  </script>";
                } else {
                    echo "Error deleting record from request_account: " . mysqli_error($conn);
                }
            }
        } else {
            echo "Error: " . $sql . "<br>" . mysqli_error($conn);
        }
    }
}

mysqli_close($conn);
?>