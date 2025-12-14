<?php
require 'function.php';

/* ======================
   JIKA SUDAH LOGIN
====================== */
if (isset($_SESSION['log']) && $_SESSION['log'] === true) {
    header("Location: index.php");
    exit;
}

/* ======================
   PROSES LOGIN
====================== */
if (isset($_POST['login'])) {

    $email    = mysqli_real_escape_string($conn, $_POST['email']);
    $password = $_POST['password'];

    $query = mysqli_query(
        $conn,
        "SELECT * FROM buatakun WHERE email='$email' LIMIT 1"
    );

    if (mysqli_num_rows($query) === 1) {

        $data = mysqli_fetch_assoc($query);

        // PASSWORD BIASA (TANPA HASH)
        if ($password === $data['password']) {

            $_SESSION['log']   = true;
            $_SESSION['email'] = $data['email'];
            $_SESSION['nama']  = $data['nama'];

            header("Location: index.php");
            exit;
        }
    }

    echo "<script>
        alert('Email atau Password salah');
        window.location='login.php';
    </script>";
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login</title>

    <link href="css/styles.css" rel="stylesheet">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.1/js/all.min.js"
            crossorigin="anonymous"></script>
</head>

<body class="bg-primary">
<div id="layoutAuthentication">
    <div id="layoutAuthentication_content">
        <main>
            <div class="container">
                <div class="row justify-content-center">
                    <div class="col-lg-5">

                        <div class="card shadow-lg border-0 rounded-lg mt-5">

                            <!-- HEADER -->
                            <div class="card-header">
                                <h3 class="text-center font-weight-light my-4">
                                    Login
                                </h3>
                            </div>

                            <!-- BODY -->
                            <div class="card-body">
                                <form method="post">

                                    <div class="form-group">
                                        <label class="small mb-1">Email</label>
                                        <input type="email"
                                               name="email"
                                               class="form-control py-4"
                                               placeholder="Enter email address"
                                               required>
                                    </div>

                                    <div class="form-group">
                                        <label class="small mb-1">Password</label>
                                        <input type="password"
                                               name="password"
                                               class="form-control py-4"
                                               placeholder="Enter password"
                                               required>
                                    </div>

                                    <div class="form-group d-flex align-items-center
                                                justify-content-between mt-4 mb-0">
                                        <a class="small" href="password.php">
                                            Forgot Password?
                                        </a>
                                        <button type="submit"
                                                name="login"
                                                class="btn btn-primary">
                                            Login
                                        </button>
                                    </div>

                                </form>
                            </div>

                            <!-- FOOTER -->
                            <div class="card-footer text-center">
                                <div class="small">
                                    <a href="register.php">
                                        Need an account? Sign up!
                                    </a>
                                </div>
                            </div>

                        </div>

                    </div>
                </div>
            </div>
        </main>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"
        crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.5.3/dist/js/bootstrap.bundle.min.js"
        crossorigin="anonymous"></script>
<script src="js/scripts.js"></script>
</body>
</html>
