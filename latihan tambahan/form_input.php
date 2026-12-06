<?php

require_once __DIR__ . '/class/Form.php';

$form = new Form("proses_form.php", "Simpan Data");

$form->addField("nama", "Nama Lengkap", "text", [], true);

$form->addField("email", "Email", "text", [], true);

$form->addField("tanggal_lahir", "Tanggal Lahir", "date", [], true);

$form->addField("password", "Password", "password");

$form->addField("kelas", "Kelas", "radio", [
    "A" => "Kelas A",
    "B" => "Kelas B"
]);

$form->addField("semester", "Semester", "select", [
    "1" => "Semester 1",
    "2" => "Semester 2",
    "3" => "Semester 3"
], true, "2");

$form->addField("hobi", "Hobi", "checkbox", [
    "Membaca" => "Membaca",
    "Coding" => "Coding",
    "Olahraga" => "Olahraga"
]);

$form->addField(
    "alamat",
    "Alamat Lengkap",
    "textarea",
    [],
    true,
    "Masukkan alamat lengkap Anda"
);

?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Form Input Mahasiswa</title>
</head>
<body>

    <h2>Form Input Mahasiswa</h2>

    <?php $form->displayForm(); ?>

</body>
</html>