<?php
// includes/mail_helper.php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require_once __DIR__ . '/../vendor/autoload.php'; // Adjust based on your PHPMailer location

function sendStatusEmail($studentEmail, $studentName, $status) {
    $mail = new PHPMailer(true);

    try {
        // Server settings
        $mail->isSMTP();
        $mail->Host       = 'smtp.gmail.com'; // Use your SMTP host
        $mail->SMTPAuth   = true;
        $mail->Username   = 'your_gmail@gmail.com'; // Your Gmail
        $mail->Password   = 'your_app_password'; // Your App Password
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port       = 587;

        // Recipients
        $mail->setFrom('no-reply@wphii.edu.ph', 'WPHII Enrollment');
        $mail->addAddress($studentEmail, $studentName);

        // Content
        $mail->isHTML(true);
        $mail->Subject = "Enrollment Status Update: $status";
        
        $body = "<h2>Dear $studentName,</h2>";
        if ($status === 'Approved') {
            $body .= "<p>We are pleased to inform you that your enrollment application at <strong>West Prime Horizon Institute Inc.</strong> has been <strong>APPROVED</strong>.</p>";
            $body .= "<p>Welcome to our institution! Please log in to your portal to see further instructions.</p>";
        } else {
            $body .= "<p>We regret to inform you that your enrollment application has been <strong>REJECTED</strong>.</p>";
            $body .= "<p>For more information or to appeal this decision, please visit the school registrar office.</p>";
        }
        $body .= "<p>Best regards,<br>WPHII Registrar</p>";

        $mail->Body = $body;

        $mail->send();
        return true;
    } catch (Exception $e) {
        return false;
    }
}
?>
