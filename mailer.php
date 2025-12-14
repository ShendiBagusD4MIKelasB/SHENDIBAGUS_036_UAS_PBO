<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require __DIR__ . "/vendor/autoload.php";

$mail = new PHPMailer(true);

try {
    // DEBUG (aktifkan kalau mau lihat error)
    // $mail->SMTPDebug = 2;
    // $mail->Debugoutput = 'html';

    // SMTP
    $mail->isSMTP();
    $mail->Host       = "smtp.gmail.com"; 
    $mail->SMTPAuth   = true;
    $mail->Username   = "shendib287@gmail.com";
    $mail->Password   = "alaw xxvx ajad qqoc"; // APP PASSWORD
    $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
    $mail->Port       = 587;

    // PENGIRIM & PENERIMA
    $mail->setFrom("shendib287@gmail.com", "Test Mail");
    $mail->addAddress("shendib28@gmail.com");

    // ISI EMAIL
    $mail->isHTML(true);
    $mail->Subject = "Tes Email PHPMailer";
    $mail->Body    = "<h3>Email berhasil dikirim</h3><p>PHPMailer OK</p>";

    // KIRIM
    $mail->send();
    echo "✅ Email berhasil dikirim";

} catch (Exception $e) {
    echo "❌ Email gagal: {$mail->ErrorInfo}";
}
