<?php

// Mengambil ID artikel
$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;

// Memeriksa ID
if ($id <= 0) {
    die("ID artikel tidak valid.");
}

// Memeriksa apakah artikel tersedia
$artikel = $db->getArticleById($id);

if (!$artikel) {
    die("Artikel tidak ditemukan.");
}

// Menghapus artikel
if ($db->deleteArticle($id)) {

    header("Location: /lab10web_php_oop/artikel/index");
    exit;

} else {

    echo "Artikel gagal dihapus.";

}

?>