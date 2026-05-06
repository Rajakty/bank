<?php
require __DIR__ . '/PHPMailer/src/Exception.php';
require __DIR__ . '/PHPMailer/src/PHPMailer.php';
require __DIR__ . '/PHPMailer/src/SMTP.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

function sendOtpMail($toEmail, $toName, $subject, $bodyHtml){
    $mail = new PHPMailer(true);

    try {
        $mail->isSMTP();
        $mail->Host = 'smtp.gmail.com';
        $mail->SMTPAuth = true;

        $mail->Username = 'nationalbank.project@gmail.com';
        $mail->Password = 'goynnyjzkftwfhnh';

        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port = 587;

        $mail->setFrom('nationalbank.project@gmail.com', 'National Bank');
        $mail->addAddress($toEmail, $toName);
        $mail->addReplyTo('nationalbank.project@gmail.com', 'Support');

        $mail->isHTML(true);
        $mail->Subject = $subject;
        $mail->Body = $bodyHtml;
        $mail->AltBody = strip_tags(str_replace(["<br>", "<br/>", "<br />"], "\n", $bodyHtml));

        $mail->SMTPDebug = 0;

        $mail->send();

        return [
            'success' => true,
            'message' => 'Mail sent successfully'
        ];

    } catch (Exception $e) {
        return [
            'success' => false,
            'message' => $mail->ErrorInfo
        ];
    }
}
?>