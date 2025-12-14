<?php
session_start();

/* ======================
   KONEKSI DATABASE
====================== */
$conn = mysqli_connect("localhost", "root", "", "stockbarang");

if (!$conn) {
    die("Koneksi database gagal: " . mysqli_connect_error());
}

/* =========================
   TAMBAH BARANG BARU
========================= */
if (isset($_POST['addnewbarang'])) {

    $namabarang = $_POST['namabarang'];
    $deskripsi  = $_POST['deskripsi'];
    $stock      = $_POST['stock'];

    mysqli_query($conn,
        "INSERT INTO stock (namabarang, deskripsi, stock)
         VALUES ('$namabarang','$deskripsi','$stock')"
    );

    header('Location: index.php');
    exit;
}

/* =========================
   BARANG MASUK
========================= */
if (isset($_POST['barangmasuk'])) {

    $barangnya = $_POST['barangnya'];
    $penerima  = $_POST['penerima'];
    $qty       = $_POST['qty'];

    $cek  = mysqli_query($conn, "SELECT stock FROM stock WHERE idbarang='$barangnya'");
    $data = mysqli_fetch_assoc($cek);

    $stockbaru = $data['stock'] + $qty;

    mysqli_query($conn,
        "INSERT INTO masuk (idbarang, keterangan, qty)
         VALUES ('$barangnya','$penerima','$qty')"
    );

    mysqli_query($conn,
        "UPDATE stock SET stock='$stockbaru'
         WHERE idbarang='$barangnya'"
    );

    header('Location: masuk.php');
    exit;
}

/* =========================
   BARANG KELUAR
========================= */
if (isset($_POST['addbarangkeluar'])) {

    $barangnya = $_POST['barangnya'];
    $penerima  = $_POST['penerima'];
    $qty       = $_POST['qty'];

    $cek  = mysqli_query($conn, "SELECT stock FROM stock WHERE idbarang='$barangnya'");
    $data = mysqli_fetch_assoc($cek);

    $stockbaru = $data['stock'] - $qty;

    mysqli_query($conn,
        "INSERT INTO keluar (idbarang, penerima, qty)
         VALUES ('$barangnya','$penerima','$qty')"
    );

    mysqli_query($conn,
        "UPDATE stock SET stock='$stockbaru'
         WHERE idbarang='$barangnya'"
    );

    header('Location: keluar.php');
    exit;
}

/* =========================
   BUAT AKUN / REGISTER
========================= */
if (isset($_POST['buatakun'])) {

    $nama    = trim($_POST['firstname']) . ' ' . trim($_POST['lastname']);
    $email   = trim($_POST['email']);
    $pass    = $_POST['password'];
    $confirm = $_POST['confirmpassword'];

    // CEK PASSWORD
    if ($pass !== $confirm) {
        echo "<script>
            alert('Password dan Confirm Password tidak sama!');
            window.location='register.php';
        </script>";
        exit;
    }

    // SIMPAN PASSWORD BIASA (TANPA HASH)
    mysqli_query($conn, "
        INSERT INTO buatakun (nama, email, password)
        VALUES ('$nama', '$email', '$pass')
    ");

    header("Location: login.php");
    exit;
}

/* =========================
   RESET PASSWORD (SIMULASI)
========================= */
$error = "";
$success = "";

if (isset($_POST['reset'])) {

    $email = mysqli_real_escape_string($conn, $_POST['email']);

    $cek = mysqli_query($conn,
        "SELECT * FROM buatakun WHERE email='$email'"
    );

    if (mysqli_num_rows($cek) == 0) {
        $error = "Email tidak terdaftar!";
    } else {

        // SIMULASI TOKEN (TIDAK HASH PASSWORD)
        $token   = bin2hex(random_bytes(16));
        $expires = date("Y-m-d H:i:s", time() + 1800);

        mysqli_query($conn,
            "DELETE FROM password_reset WHERE email='$email'"
        );

        mysqli_query($conn,
            "INSERT INTO password_reset (email, token, expires)
             VALUES ('$email','$token','$expires')"
        );

        $success = "Link reset password berhasil dibuat (simulasi).";
    }
}
?>
