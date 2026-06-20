<?php
$db_name = 'mysql:host=localhost;dbname=signuptrial';
$user_name = 'root';
$user_password = '';

try {
    $conn = new PDO($db_name, $user_name, $user_password);

    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    echo "Connected successfully</br>";

    $fname = filter_var($_POST['fname'], FILTER_SANITIZE_STRING);
    $lname = filter_var($_POST['lname'], FILTER_SANITIZE_STRING);
    $email = filter_var($_POST['email'], FILTER_SANITIZE_EMAIL);
    $password = filter_var($_POST['password'], FILTER_SANITIZE_STRING);

    $sql = "INSERT INTO req_account (FirstName, LastName, Password, EmailAddress) 
            VALUES (:fname, :lname, :password, :email)";

    $stmt = $conn->prepare($sql);

    $stmt->bindParam(':fname', $fname);
    $stmt->bindParam(':lname', $lname);
    $stmt->bindParam(':email', $email);
    $stmt->bindParam(':password', $password);

    if ($stmt->execute()) {
        echo "<script>
            alert('Request successful. Please wait for an admin to authorize you.');
            window.location.href = 'loginform.php';
        </script>";
    } else {
        echo "Error: " . $sql . "<br>" . $conn->errorInfo();
    }

} catch (PDOException $e) {
    echo "Connection failed: " . $e->getMessage();
}
?>
