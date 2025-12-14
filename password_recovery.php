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
