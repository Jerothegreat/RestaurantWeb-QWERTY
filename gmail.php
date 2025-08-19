<?php

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'vendor/autoload.php';

function sendEmail($reservation_id, $reservation_name, $reservation_email, $phone_number, $reservation_date, $reservation_time, $message, $reservedItems) {
    try {
        $mail = new PHPMailer(true);                   
        $mail->isSMTP();                                            
        $mail->Host       = 'smtp.gmail.com';                   
        $mail->SMTPAuth   = true;                                   
        $mail->Username   = 'ookinipatchimon@gmail.com';                     
        $mail->Password   = 'nxmwifigablotslw';                               
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;            
        $mail->Port       = 465;                                    
     
        $mail->setFrom('ookinipatchimon@gmail.com', 'Patchimon Patchimon');
        $mail->addAddress($reservation_email, $reservation_name);             
        $mail->addReplyTo('ookinipatchimon@gmail.com', 'Admin');
        
        $mail->isHTML(true);                                 
        $mail->Subject = 'Reservation Details:';

        $reservedItemsHtml = '';
        if (!empty($reservedItems)) {
            $reservedItemsHtml .= "<p><strong>Reserved Items:</strong></p><ul>";
            foreach ($reservedItems as $item) {
                error_log("Item: " . print_r($item, true));
                $totalPrice = $item['quantity'] * $item['price'];
                $reservedItemsHtml .= "<li>" . htmlspecialchars($item['name']) . " (" . htmlspecialchars($item['category']) . ") 
                - Quantity: " . htmlspecialchars($item['quantity']) . " 
                - Price: ₱" . htmlspecialchars($item['price']) . 
                " - Total Price: ₱" . htmlspecialchars(number_format($totalPrice, 2)) . 
                "</li>";
            }
            $reservedItemsHtml .= "</ul>";
        } else {
            error_log("Reserved Items array is empty or not set.");
        }


        $mail->Body = "
        <html>
        <head>
            <style>
                body {
                    font-family: Arial, sans-serif;
                    line-height: 1.6;
                }
                .container {
                    margin: 20px;
                    padding: 20px;
                    border: 1px solid #ddd;
                    border-radius: 5px;
                    background-color: #f9f9f9;
                }
                .header {
                    font-size: 18px;
                    font-weight: bold;
                    margin-bottom: 10px;
                }
                .details {
                    margin-bottom: 10px;
                }
                .cancel-res {
                    align-items: center;
                    display: flex;
                }
            </style>
        </head>
        <body>
            <div class='container'>
                <div class='header'>Dear $reservation_name,</div>
                <p>Thank you for your reservation. Here are the details:</p>
                <div class='details'>
                    <strong>Reservation ID:</strong> $reservation_id<br>
                    <strong>Date:</strong> $reservation_date<br>
                    <strong>Time:</strong> $reservation_time<br>
                    <strong>Message:</strong> $message<br>
                    $reservedItemsHtml <br>
                    <p>We look forward to serving you.</p>
                    <p>For cancelation, please reply to this email.</p>
                    Best regards,<br>
                    Patchimon Patchimon
                </div>
            </div>
        </body>
        </html>";

        $mail->send();
        return true;
    } catch (Exception $e) {
        return false;
    }
}

$servername = "localhost";
$username = "root";
$password = "";
$dbname = "signuptrial";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die(json_encode(["status" => "error", "message" => "Connection failed: " . $conn->connect_error]));
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $reservation_name = $_POST["reservation_name"];
    $reservation_email = $_POST["reservation_email"];
    $phone_number = $_POST["phone_number"];
    $number_of_guests = $_POST["number_of_guests"];
    $reservation_date = $_POST["reservation_date"];
    $reservation_time = $_POST["reservation_time"];
    $message = $_POST["message"];
    $reservedItems = json_decode($_POST['reservedItems'], true);

    $stmt = $conn->prepare("SELECT SUM(number_of_guests) AS total_guests FROM reservation_tb WHERE reservation_date = ? AND reservation_time = ?");
    $stmt->bind_param("ss", $reservation_date, $reservation_time);
    $stmt->execute();
    $result = $stmt->get_result();
    $row = $result->fetch_assoc();
    $total_guests = $row['total_guests'];
    
    $stmt->close();
    
    if ($total_guests + $number_of_guests >= 11) {
        echo json_encode(["status" => "error", "message" => "Sorry, reservations for this date and time slot have reached maximum capacity. Please choose another time."]);
        exit();
    }

    $stmt = $conn->prepare("SELECT COUNT(*) AS email_count FROM reservation_tb WHERE reservation_email = ? AND reservation_date >= ?");
    $stmt->bind_param("ss", $reservation_email, $reservation_date);
    $stmt->execute();
    $result = $stmt->get_result();
    $row = $result->fetch_assoc();
    $email_count = $row['email_count'];

    $stmt->close();

    if ($email_count > 0) {
        echo json_encode(["status" => "error", "message" => "This email is already used for a pending reservation. Please use a different email or wait until the reservation date has passed."]);
        exit();
    }

    $stmt = $conn->prepare("INSERT INTO reservation_tb (reservation_name, reservation_email, phone_number, number_of_guests, reservation_date, reservation_time, message) VALUES (?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("sssisss", $reservation_name, $reservation_email, $phone_number, $number_of_guests, $reservation_date, $reservation_time, $message);
    
    if ($stmt->execute()) {
        $reservation_id = $stmt->insert_id;
        
        $stmt = $conn->prepare("INSERT INTO reserved_items (reservation_id, item_name, item_category, item_quantity, item_price, total_price) VALUES (?, ?, ?, ?, ?, ?)");
        foreach ($reservedItems as $item) {
            $total_price = $item['quantity'] * $item['price'];
            $stmt->bind_param("issidd", $reservation_id, $item['name'], $item['category'], $item['quantity'], $item['price'], $total_price);
            $stmt->execute();
        }
        $stmt->close();

        $emailSent = sendEmail($reservation_id, $reservation_name, $reservation_email, $phone_number, $reservation_date, $reservation_time, $message, $reservedItems);
        
        if ($emailSent) {
            echo json_encode(["status" => "success", "message" => "Reservation Complete! Check your Spam Email."]);
        } else {
            echo json_encode(["status" => "error", "message" => "Failed to send email."]);
        }
    } else {
        echo json_encode(["status" => "error", "message" => "Failed to save data to the database."]);
    }
} elseif ($_SERVER["REQUEST_METHOD"] == "GET") {
    $sql = "SELECT products.id, products.name, products.namejap, products.description, products.category, products.price, products.image, products.availability, products.is_best_sellercategories_tb.name AS category
            FROM products
            JOIN categories_tb ON menu_items.category_id = categories_tb.id";

    $result = $conn->query($sql);

    $data = array();

    if ($result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            $data[] = $row;
        }
    }

    header('Content-Type: application/json');
    echo json_encode($data);
}

$conn->close();
?>