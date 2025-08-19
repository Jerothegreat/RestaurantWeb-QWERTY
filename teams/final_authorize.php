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
        $fname = $_GET['fname'];
        $lname = $_GET['lname'];
        $email = $_GET['email'];
        $password = $_GET['password'];
        $date = $_GET['date'];

        $sql = "INSERT INTO staff (FirstName, LastName, Password, EmailAddress, Date_Created) 
                VALUES ('$fname', '$lname', '$password', '$email', '$date')";
        if (mysqli_query($conn, $sql)) {
            if (!empty($ID)) {
                $sql1 = "DELETE FROM req_account WHERE IDNumber = '$ID'";
                if (mysqli_query($conn, $sql1)) {
                    echo "<script>
                    alert('Account successfully authorized');
                    window.location.href = 'authorize.php';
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
            $sql1 = "DELETE FROM req_account WHERE IDNumber = '$ID'";
            if (mysqli_query($conn, $sql1)) {
                echo "<script>
                alert('Account request has been deleted');
                window.location.href = 'authorize.php';
              </script>";
            } else {
                echo "Error deleting record from request_account: " . mysqli_error($conn);
            }
        }
    }
}

mysqli_close($conn);
?>
