<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'PHPMailer/src/Exception.php';
require 'PHPMailer/src/PHPMailer.php';
require 'PHPMailer/src/SMTP.php';

$mail = new PHPMailer(true);

try {
   
    $companyName = $_POST['company_name'] ?? '';
    $webURL      = $_POST['web_url'] ?? '';
    $industry    = $_POST['industry'] ?? '';
    $phone       = $_POST['phone'] ?? '';
    $email       = $_POST['Email'] ?? ''; // Note: Capital "E"
    $address     = $_POST['address'] ?? '';
    $visaStatus  = $_POST['visastatus'] ?? '';

    
    $body  = "New Work Visa Inquiry:\n\n";
    $body .= "Company Name: $companyName\n";
    $body .= "Website: $webURL\n";
    $body .= "Industry: $industry\n";
    $body .= "Phone: $phone\n";
    $body .= "Email: $email\n";
    $body .= "Address: $address\n";
    $body .= "Visa Status: $visaStatus\n";

    
    $mail->setFrom($email, $companyName);
    $mail->addAddress('Slk@marksitsol.ai'); // 
    $mail->Subject = 'New Work Visa Submission';
    $mail->Body    = $body;

    
    if (!empty($_FILES['resume']['name'][0])) {
        foreach ($_FILES['resume']['tmp_name'] as $key => $tmp_name) {
            if ($_FILES['resume']['error'][$key] === UPLOAD_ERR_OK) {
                $mail->addAttachment($tmp_name, $_FILES['resume']['name'][$key]);
            }
        }
    }

    $mail->send();
    echo 'Application submitted successfully!';
} catch (Exception $e) {
    echo "Message could not be sent. Mailer Error: {$mail->ErrorInfo}";
}
?>
