<?php

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    exit("Akses tidak valid.");
}

function e($value)
{
    return htmlspecialchars((string)$value, ENT_QUOTES, "UTF-8");
}

$nama = trim($_POST["nama"] ?? "");
$email = trim($_POST["email"] ?? "");
$tanggal = $_POST["tanggal_lahir"] ?? "";
$password = $_POST["password"] ?? "";
$kelas = $_POST["kelas"] ?? "";
$semester = $_POST["semester"] ?? "";
$hobi = $_POST["hobi"] ?? [];
$alamat = $_POST["alamat"] ?? "";

if ($nama === "" || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    exit("Nama wajib diisi dan email harus valid.");
}

?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Hasil Form Mahasiswa</title>
</head>
<body>

    <h2>Data Mahasiswa Berhasil Diterima</h2>

    <p>Nama: <?= e($nama) ?></p>
    <p>Email: <?= e($email) ?></p>
    <p>Tanggal Lahir: <?= e($tanggal) ?></p>
    <p>Kelas: <?= e($kelas) ?></p>
    <p>Semester: <?= e($semester) ?></p>

    <p>Hobi:
        <?= e(implode(", ", is_array($hobi) ? $hobi : [])) ?>
    </p>

    <p>Alamat: <?= nl2br(e($alamat)) ?></p>

    <a href="form_input.php">Kembali ke Form</a>

</body>
</html>