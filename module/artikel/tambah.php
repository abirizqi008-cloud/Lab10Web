<?php
$db = new Database();

$pesan = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $judul = trim($_POST["judul"] ?? "");
    $isi = trim($_POST["isi"] ?? "");

    if ($judul !== "" && $isi !== "") {
        if ($db->insertArticle($judul, $isi)) {
            $pesan = "Artikel berhasil disimpan!";
        } else {
            $pesan = "Artikel gagal disimpan.";
        }
    } else {
        $pesan = "Judul dan isi artikel wajib diisi.";
    }
}
?>

<h2>Tambah Artikel</h2>

<?php if ($pesan !== ""): ?>
    <p>
        <?= htmlspecialchars($pesan) ?>
    </p>
<?php endif; ?>

<form method="post">

    <label>Judul Artikel</label><br>
    <input
        type="text"
        name="judul"
        required
    >

    <br><br>

    <label>Isi Artikel</label><br>
    <textarea
        name="isi"
        required
    ></textarea>

    <br><br>

    <button type="submit">Simpan</button>

</form>

<p>
    <a href="/lab10web_php_oop/artikel/index">
        Kembali ke Daftar Artikel
    </a>
</p>