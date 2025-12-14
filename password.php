<?php
session_start();
$conn = mysqli_connect("localhost", "root", "", "stockbarang");

// ✅ TAMBAHKAN INI
$error = "";
$success = "";

// =============================
// PROSES RESET PASSWORD
// =============================
if (isset($_POST['reset'])) {

    $email = mysqli_real_escape_string($conn, $_POST['email']);

    $cek = mysqli_query($conn,
        "SELECT * FROM buatakun WHERE email='$email'"
    );

    if (mysqli_num_rows($cek) == 0) {
        $error = "Email tidak terdaftar! Masukkan email yang valid.";
    } else {

        $token = bin2hex(random_bytes(32));
        $expires = date("Y-m-d H:i:s", time() + 1800);

        mysqli_query($conn,
            "DELETE FROM password_reset WHERE email='$email'"
        );

        mysqli_query($conn,
            "INSERT INTO password_reset (email, token, expires)
             VALUES ('$email','$token','$expires')"
        );

        $success = "Link reset password berhasil dibuat.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Password Recovery</title>
    <link href="css/styles.css" rel="stylesheet">
</head>

<body class="bg-primary">

<div id="layoutAuthentication">
    <div id="layoutAuthentication_content">
        <main>
            <div class="container">
                <div class="row justify-content-center">
                    <div class="col-lg-5">
                        <div class="card shadow-lg border-0 rounded-lg mt-5">

                            <div class="card-header">
                                <h3 class="text-center my-4">Password Recovery</h3>
                            </div>

                            <div class="card-body">

                                <div class="small mb-3 text-muted">
                                    Masukkan email yang terdaftar
                                </div>

                                <!-- ❌ ERROR -->
                                <?php if ($error): ?>
                                    <div class="alert alert-danger small">
                                        <?= $error ?>
                                    </div>
                                <?php endif; ?>

                                <!-- ✅ SUCCESS -->
                                <?php if ($success): ?>
                                    <div class="alert alert-success small">
                                        <?= $success ?>
                                    </div>
                                <?php endif; ?>

                                <form method="POST">
                                    <div class="form-group">
                                        <label class="small mb-1">Email</label>
                                        <input type="email"
                                               name="email"
                                               class="form-control py-4"
                                               placeholder="Enter email"
                                               required>
                                    </div>

                                    <button type="submit"
                                            name="reset"
                                            class="btn btn-primary btn-block">
                                        Reset Password
                                    </button>
                                </form>

                            </div>

                            <div class="card-footer text-center">
                                <a class="small" href="login.php">
                                    Kembali ke Login
                                </a>
                            </div>

                        </div>
                    </div>
                </div>
            </div>
        </main>
    </div>
</div>

</body>
</html>
