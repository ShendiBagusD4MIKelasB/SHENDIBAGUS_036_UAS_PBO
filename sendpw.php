<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'PHPMailer/src/Exception.php';
require 'PHPMailer/src/PHPMailer.php';
require 'PHPMailer/src/SMTP.php';

// ======================
// KONEKSI DATABASE
// ======================
$conn = mysqli_connect("localhost","root","","stockbarang");
if (!$conn) die("Koneksi database gagal");

// ======================
// VALIDASI EMAIL
// ======================
if (empty($_POST['email'])) die("Email wajib diisi");
$email = $_POST['email'];

// ======================
// CEK EMAIL
// ======================
$stmt = mysqli_prepare($conn, "SELECT email FROM buatakun WHERE email=?");
mysqli_stmt_bind_param($stmt, "s", $email);
mysqli_stmt_execute($stmt);
mysqli_stmt_store_result($stmt);

if (mysqli_stmt_num_rows($stmt) === 0) {
    die("Email tidak terdaftar");
}
mysqli_stmt_close($stmt);

// ======================
// BUAT TOKEN
// ======================
$token = bin2hex(random_bytes(16));
$tokenHash = hash("sha256", $token);
$expiry = date("Y-m-d H:i:s", time() + 1800);

// ======================
// SIMPAN TOKEN
// ======================
$stmt = mysqli_prepare($conn,
    "UPDATE buatakun SET reset_token=?, reset_expiry=? WHERE email=?"
);
mysqli_stmt_bind_param($stmt, "sss", $tokenHash, $expiry, $email);
mysqli_stmt_execute($stmt);
mysqli_stmt_close($stmt);

// ======================
// LINK RESET
// ======================
$link = "http://localhost/stokbarang/password_reset.php?token=$token";

// ======================
// KIRIM EMAIL
// ======================
$mail = new PHPMailer(true);

try {
    // $mail->SMTPDebug = 2; // aktifkan jika debug
    $mail->isSMTP();
    $mail->Host       = 'smtp.gmail.com';
    $mail->SMTPAuth   = true;
    $mail->Username   = 'shendib287@gmail.com';
    $mail->Password   = 'alaw xxvx ajad qqoc'; // APP PASSWORD
    $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
    $mail->Port       = 587;

    $mail->setFrom('shendib287@gmail.com', 'Stock Barang');
    $mail->addAddress($email);

    $mail->isHTML(true);
    $mail->Subject = 'Reset Password';
    $mail->Body = "
        <h3>Reset Password</h3>
        <p>Klik link berikut:</p>
        <a href='$link'>$link</a>
        <br><small>Link berlaku 30 menit</small>
    ";

    $mail->send();
    echo "✅ Email reset password berhasil dikirim. Silakan cek inbox.";

} catch (Exception $e) {
    echo "❌ Email gagal dikirim: {$mail->ErrorInfo}";
}
