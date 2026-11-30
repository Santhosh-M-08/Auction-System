<?php

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require '../PHPMailer-master/src/Exception.php';
require '../PHPMailer-master/src/PHPMailer.php';
require '../PHPMailer-master/src/SMTP.php';

function sendEmail($to, $subject, $message) {

    $mail = new PHPMailer(true);

    try {

        $mail->isSMTP();

        $mail->Host = 'smtp.gmail.com';

        $mail->SMTPAuth = true;

        $mail->Username = getenv("SMTP_EMAIL");

        $mail->Password = getenv("SMTP_PASSWORD");

        $mail->SMTPSecure = 'tls';

        $mail->Port = 587;

        $mail->setFrom(
            getenv("SMTP_EMAIL"),
            'Auction System'
        );

        $mail->addAddress($to);

        $mail->isHTML(true);

        $mail->Subject = $subject;

        $mail->Body = $message;

        $mail->send();

    } catch (Exception $e) {

        echo "Email Failed";
    }
}

?>