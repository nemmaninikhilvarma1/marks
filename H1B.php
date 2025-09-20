<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'PHPMailer/src/Exception.php';
require 'PHPMailer/src/PHPMailer.php';
require 'PHPMailer/src/SMTP.php';

$mail = new PHPMailer(true);

try {
    
    $firstName   = $_POST['fname']         ?? '';
    $lastName    = $_POST['lname']         ?? '';
    $email       = $_POST['email']         ?? '';
    $phone       = $_POST['phone']         ?? '';
    $address     = $_POST['address']       ?? '';
    $mastersIn   = $_POST['masters_in']    ?? '';
    $university  = $_POST['university']    ?? '';
    $visaStatus  = $_POST['visastatus']    ?? '';
    $messageText = $_POST['message']       ?? '';

    
    $jobTypes = '';
    if (isset($_POST['jobType']) && is_array($_POST['jobType'])) {
        foreach ($_POST['jobType'] as $key => $value) {
            $label = ucwords(str_replace('_', ' ', $key));
            $jobTypes .= "$label: $value\n";
        }
    }

    
    $body  = "H1B application:\n\n";
    $body .= "First Name: $firstName\n";
    $body .= "Last Name: $lastName\n";
    $body .= "Email: $email\n";
    $body .= "Phone: $phone\n";
    $body .= "Address: $address\n\n";
    $body .= "H1B Status:\n$jobTypes\n";
    $body .= "Master's In: $mastersIn\n";
    $body .= "University: $university\n";
    $body .= "Visa Status: $visaStatus\n\n";
    $body .= "Message:\n$messageText\n";

    
    $mail->setFrom($email, "$firstName $lastName");
    $mail->addAddress('Slk@marksitsol.ai');//
    $mail->Subject = 'New Job Application Received';
    $mail->Body    = $body;

    
    if (!empty($_FILES['resume']['name'][0])) {
        foreach ($_FILES['resume']['tmp_name'] as $i => $tmpName) {
            if ($_FILES['resume']['error'][$i] === UPLOAD_ERR_OK) {
                $fileName = $_FILES['resume']['name'][$i];
                $mail->addAttachment($tmpName, $fileName);
            }
        }
    }

    $mail->send();
    echo 'Application submitted successfully!';
} catch (Exception $e) {
    echo "Message could not be sent. Mailer Error: {$mail->ErrorInfo}";
}
?>
