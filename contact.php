<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'PHPMailer/src/Exception.php';
require 'PHPMailer/src/PHPMailer.php';
require 'PHPMailer/src/SMTP.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['name'] ?? '';
    $company = $_POST['company'] ?? '';
    $email = $_POST['email'] ?? '';
    $phone = $_POST['phone'] ?? '';
    $country = $_POST['country'] ?? '';
    $service = $_POST['service'] ?? '';
    $employees = $_POST['employees'] ?? '';
    $method = $_POST['method'] ?? '';
    $subject = $_POST['subject'] ?? '';
    $message = $_POST['message'] ?? '';

    $mail = new PHPMailer(true);

    try {
        // Server settings
        $mail->isSMTP();
        $mail->Host       = 'smtp.gmail.com';
        $mail->SMTPAuth   = true;
        $mail->Username   = 'hamiltonsmart30@gmail.com';
        $mail->Password   = 'kbfiuhcklrmpmvsd'; // Gmail App Password
        $mail->SMTPSecure = 'tls';
        $mail->Port       = 587;

        // Recipients
        $mail->setFrom('hamiltonsmart30@gmail.com', 'Website Contact Form');
        $mail->addAddress('hamiltonsmart30@gmail.com', 'Hamilton');
        $mail->addReplyTo($email, $name);


        // Content
        $mail->isHTML(true);
        $mail->Subject = $subject;
        $mail->Body    = nl2br("Message from: $name<br><br>$company<br><br>$email<br><br>$phone<br><br>$country<br><br>$service<br><br>$employees<br><br>$method<br><br>$subject<br><br>$message");

        // Send & respond
        if ($mail->send()) {
            echo "OK"; // ✅ Only return "OK" for success
        } else {
            echo "Mailer Error: {$mail->ErrorInfo}";
        }
    } catch (Exception $e) {
        echo "Mailer Exception: {$mail->ErrorInfo}";
    }
}
?>
