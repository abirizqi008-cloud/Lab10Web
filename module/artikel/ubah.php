<?php

// Mengambil ID artikel dari URL
$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;

// Mengambil data artikel
$artikel = $db->getArticleById($id);

// Memeriksa apakah artikel ditemukan
if (!$artikel) {
    echo "<p>Artikel tidak ditemukan!</p>";
    return;
}

// Memproses form ketika tombol disimpan
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $judul = trim($_POST["judul"]);
    $isi = trim($_POST["isi"]);

    if ($judul !== "" && $isi !== "") {

        if ($db->updateArticle($id, $judul, $isi)) {
            echo "<p>Artikel berhasil diperbarui!</p>";
            echo '<p><a href="/lab10web_php_oop/artikel/index">Kembali ke Daftar Artikel</a></p>';
            return;
        } else {
            echo "<p>Gagal memperbarui artikel!</p>";
        }

    } else {
        echo "<p>Judul dan isi artikel wajib diisi.</p>";
    }
}

?>

<h2>Ubah Artikel</h2>

<form method="post">

    <label>Judul Artikel</label><br>
    <input
        type="text"
        name="judul"
        value="<?php echo htmlspecialchars($artikel['judul']); ?>"
        required
    >

    <br><br>

    <label>Isi Artikel</label><br>
    <textarea name="isi" required><?php
        echo htmlspecialchars($artikel['isi']);
    ?></textarea>

    <br><br>

    <button type="submit">Simpan Perubahan</button>

</form>

<p>
    <a href="/lab10web_php_oop/artikel/index">
        Kembali ke Daftar Artikel
    </a>
</p>