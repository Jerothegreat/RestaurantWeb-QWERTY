<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require_once dirname(__DIR__) . '/vendor/autoload.php';
require_once dirname(__DIR__) . '/config.php';

function sendEmail($reservation_id, $reservation_name, $reservation_email, $phone_number, $reservation_date, $reservation_time, $message, $reservedItems) {
    try {
        $mail = new PHPMailer(true);
        $mail->isSMTP();
        $mail->Host       = SMTP_HOST;
        $mail->SMTPAuth   = true;
        $mail->Username   = SMTP_USER;
        $mail->Password   = SMTP_PASS;
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;
        $mail->Port       = SMTP_PORT;

        $mail->setFrom(SMTP_USER, RESTAURANT_NAME);
        $mail->addAddress($reservation_email, $reservation_name);
        $mail->addReplyTo(SMTP_USER, 'Admin');

        $mail->isHTML(true);
        $mail->Subject = 'Reservation Confirmation – ' . RESTAURANT_NAME;

        $itemsHtml = '';
        if (!empty($reservedItems)) {
            $itemsHtml .= "<p><strong>Reserved Items:</strong></p><ul>";
            foreach ($reservedItems as $item) {
                $total = $item['quantity'] * $item['price'];
                $itemsHtml .= "<li>" . htmlspecialchars($item['name']) . " (" . htmlspecialchars($item['category']) . ") "
                    . "× " . htmlspecialchars($item['quantity'])
                    . " — ₱" . number_format($total, 2) . "</li>";
            }
            $itemsHtml .= "</ul>";
        }

        $mail->Body = "
        <html><body style='font-family:Arial,sans-serif;line-height:1.6;'>
          <div style='max-width:600px;margin:20px auto;padding:20px;border:1px solid #ddd;border-radius:8px;'>
            <h2 style='color:#c0392b;'>Reservation Confirmed</h2>
            <p>Dear <strong>{$reservation_name}</strong>, thank you for choosing " . RESTAURANT_NAME . "!</p>
            <p><strong>Reservation ID:</strong> {$reservation_id}<br>
               <strong>Date:</strong> {$reservation_date}<br>
               <strong>Time:</strong> {$reservation_time}<br>
               <strong>Notes:</strong> {$message}</p>
            {$itemsHtml}
            <p>We look forward to serving you.<br>— " . RESTAURANT_NAME . " Team</p>
          </div>
        </body></html>";

        $mail->send();
        return true;
    } catch (Exception $e) {
        return false;
    }
}

$conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
if ($conn->connect_error) {
    die(json_encode(["status" => "error", "message" => "Connection failed"]));
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $reservation_name  = $_POST["reservation_name"];
    $reservation_email = $_POST["reservation_email"];
    $phone_number      = $_POST["phone_number"];
    $number_of_guests  = (int) $_POST["number_of_guests"];
    $reservation_date  = $_POST["reservation_date"];
    $reservation_time  = $_POST["reservation_time"];
    $message           = $_POST["message"];
    $reservedItems     = json_decode($_POST['reservedItems'], true);

    $stmt = $conn->prepare("SELECT SUM(number_of_guests) AS total_guests FROM reservation_tb WHERE reservation_date = ? AND reservation_time = ?");
    $stmt->bind_param("ss", $reservation_date, $reservation_time);
    $stmt->execute();
    $total_guests = $stmt->get_result()->fetch_assoc()['total_guests'] ?? 0;
    $stmt->close();

    if ($total_guests + $number_of_guests >= 11) {
        echo json_encode(["status" => "error", "message" => "This time slot is fully booked. Please choose another time."]);
        exit();
    }

    $stmt = $conn->prepare("SELECT COUNT(*) AS cnt FROM reservation_tb WHERE reservation_email = ? AND reservation_date >= ?");
    $stmt->bind_param("ss", $reservation_email, $reservation_date);
    $stmt->execute();
    if ($stmt->get_result()->fetch_assoc()['cnt'] > 0) {
        echo json_encode(["status" => "error", "message" => "This email already has a pending reservation."]);
        exit();
    }
    $stmt->close();

    $stmt = $conn->prepare("INSERT INTO reservation_tb (reservation_name, reservation_email, phone_number, number_of_guests, reservation_date, reservation_time, message) VALUES (?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("sssisss", $reservation_name, $reservation_email, $phone_number, $number_of_guests, $reservation_date, $reservation_time, $message);

    if ($stmt->execute()) {
        $reservation_id = $stmt->insert_id;
        $stmt2 = $conn->prepare("INSERT INTO reserved_items (reservation_id, item_name, item_category, item_quantity, item_price, total_price) VALUES (?, ?, ?, ?, ?, ?)");
        foreach ($reservedItems as $item) {
            $total_price = $item['quantity'] * $item['price'];
            $stmt2->bind_param("issidd", $reservation_id, $item['name'], $item['category'], $item['quantity'], $item['price'], $total_price);
            $stmt2->execute();
        }
        $stmt2->close();

        $sent = sendEmail($reservation_id, $reservation_name, $reservation_email, $phone_number, $reservation_date, $reservation_time, $message, $reservedItems);
        echo json_encode($sent
            ? ["status" => "success", "message" => "Reservation confirmed! Check your email."]
            : ["status" => "error", "message" => "Reservation saved but email failed to send."]);
    } else {
        echo json_encode(["status" => "error", "message" => "Failed to save reservation."]);
    }
}

$conn->close();
?>
