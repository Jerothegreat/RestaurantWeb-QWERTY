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
    $ID = $_GET['id'];
    $action = $_GET['action'];

    if ($action == 'submit') {
        $date = $_GET['date'];
        $time = $_GET['time'];
        $name = $_GET['name'];
        $guests = $_GET['guests'];
        $message = $_GET['message'];

        $sql = "INSERT INTO pre_order (preorder_name, nog, preorder_date, preorder_time, message, reservation_id) 
                VALUES ('$name', '$guests', '$date', '$time', '$message', '$ID')";
        if (mysqli_query($conn, $sql)) {
            if (!empty($ID)) {
                $sql1 = "DELETE FROM reservation_tb WHERE reservation_id = '$ID'";
                if (mysqli_query($conn, $sql1)) {
                    echo "<script>
                    alert('Booking preordered')
                    window.location.href = './upcoming-booking/upcoming-booking.php';
                  </script>";
                } else {
                    echo "Error deleting record from request_account: " . mysqli_error($conn);
                }
            }
        } else {
            echo "Error: " . $sql . "<br>" . mysqli_error($conn);
        }
    } elseif ($action == 'delete') {
        if (!empty($ID)) {
            $sql1 = "DELETE FROM reservation_tb WHERE reservation_id = '$ID'";
            if (mysqli_query($conn, $sql1)) {
                echo "<script>
                alert('Account request has been deleted');
                window.location.href = './upcoming-booking/upcoming-booking.php';
              </script>";
            } else {
                echo "Error deleting record from request_account: " . mysqli_error($conn);
            }
        }
    }
}

mysqli_close($conn);
?>
