<?php
$db_name = "localhost";
$user_name = 'root';
$user_password = '';
$dbname = "signuptrial";
$conn = new mysqli($db_name, $user_name, $user_password, $dbname);

if ($conn->connect_error) {
    die('Connection failed: ' . $conn->connect_error);
}

$current_date = date('Y-m-d');
$current_time = date('H:i:00');

// Fetch records where the reservation date and time are in the past
$move_sql = "SELECT * FROM r_asc WHERE reservation_date <= '$current_date' AND reservation_time <= '$current_time'";
$result = $conn->query($move_sql);

if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $id = $row["reservation_id"];
        $name = $row["reservation_name"];
        $guests = $row["number_of_guests"];
        $date = $row["reservation_date"];
        $time = $row["reservation_time"];
        $message = $row["message"];

        // Insert the data into the pending_tb
        $insert_sql = "INSERT INTO pending_tb (pending_name, nog, pending_date, pending_time, message)
                        VALUES ('$name', '$guests', '$date', '$time', '$message')";
    
            $delete_sql = "DELETE FROM r_asc WHERE reservation_id = '$id'";
    }
}

$conn->close();
?>
