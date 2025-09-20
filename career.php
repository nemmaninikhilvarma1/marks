<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'PHPMailer/src/Exception.php';
require 'PHPMailer/src/PHPMailer.php';
require 'PHPMailer/src/SMTP.php';

$mail = new PHPMailer(true);

try {
    
    $firstName = $_POST['fname'] ?? '';
    $lastName = $_POST['lname'] ?? '';
    $email = $_POST['email'] ?? '';
    $phone = $_POST['phone'] ?? '';
    $address = $_POST['address'] ?? '';
    $messageText = $_POST['message'] ?? '';
    $jobTypes = isset($_POST['jobType']) ? implode(", ", $_POST['jobType']) : 'None';

    
    $body = "New job application:\n";
    $body .= "First Name: $firstName\n";
    $body .= "Last Name: $lastName\n";
    $body .= "Email: $email\n";
    $body .= "Phone: $phone\n";
    $body .= "Address: $address\n";
    $body .= "Job Type: $jobTypes\n";
    $body .= "Message: $messageText\n";

    
    $mail->setFrom($email, "$firstName $lastName");
    $mail->addAddress('Slk@marksitsol.ai');//
    $mail->Subject = "New Job Application Received";
    $mail->Body = $body;

    
    if (!empty($_FILES['resume']['name'][0])) {
        foreach ($_FILES['resume']['tmp_name'] as $key => $tmp_name) {
            if ($_FILES['resume']['error'][$key] === UPLOAD_ERR_OK) {
                $mail->addAttachment($tmp_name, $_FILES['resume']['name'][$key]);
            }
        }
    }

    $mail->send();
    echo "Application submitted successfully!";
} catch (Exception $e) {
    echo "Message could not be sent. Mailer Error: {$mail->ErrorInfo}";
}
?>
