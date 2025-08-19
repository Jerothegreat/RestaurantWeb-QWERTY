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
    $ID1 = $_GET['id1'];
    $action = $_GET['action'];

    if ($action == 'submit') {
        $date = $_GET['date'];
        $time = $_GET['time'];
        $name = $_GET['name'];
        $guests = $_GET['guests'];
        $message = $_GET['message'];

        $sql = "INSERT INTO transaction_tb (trans_name, nog, trans_date, trans_time, message, reservation_id) 
                VALUES ('$name', '$guests', '$date', '$time', '$message', '$ID')";
        if (mysqli_query($conn, $sql)) {
            echo "<script>
                    alert('Sent into Transactions')
                    window.location.href = './past-booking/past-booking.php';
                  </script>";
        } else {
            echo "Error: " . $sql . "<br>" . mysqli_error($conn);
        }
    }
}

mysqli_close($conn);
?>
