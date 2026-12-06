<?php

$keyword = isset($_GET['q']) ? trim($_GET['q']) : '';

if ($keyword !== '') {
    $artikel = $db->searchArticles($keyword);
} else {
    $artikel = $db->getAllArticles();
}

?>

<h2>Daftar Artikel</h2>

<a href="tambah">+ Tambah Artikel</a>

<br><br>

<form method="get" action="">
    <input
        type="text"
        name="q"
        placeholder="Cari judul artikel..."
        value="<?php echo htmlspecialchars($keyword); ?>"
    >

    <button type="submit">Cari</button>

    <a href="/lab10web_php_oop/artikel/index">
        Reset
    </a>
</form>

<br>

<?php if ($keyword !== ''): ?>
    <p>
        Hasil pencarian untuk:
        <strong><?php echo htmlspecialchars($keyword); ?></strong>
    </p>
<?php endif; ?>

<table border="1" cellpadding="10" cellspacing="0">

    <tr>
        <th>No</th>
        <th>Judul Artikel</th>
        <th>Isi Artikel</th>
        <th>Tanggal Dibuat</th>
        <th>Aksi</th>
    </tr>

    <?php if (count($artikel) > 0): ?>

        <?php $no = 1; ?>

        <?php foreach ($artikel as $row): ?>

            <tr>
                <td><?php echo $no++; ?></td>

                <td>
                    <?php echo htmlspecialchars($row["judul"]); ?>
                </td>

                <td>
                    <?php echo nl2br(htmlspecialchars($row["isi"])); ?>
                </td>

                <td>
                    <?php echo htmlspecialchars($row["created_at"] ?? "-"); ?>
                </td>

                <td>
                    <a href="/lab10web_php_oop/artikel/ubah?id=<?php echo $row['id']; ?>">
                        Ubah
                    </a>

                    |

                    <a href="/lab10web_php_oop/artikel/hapus?id=<?php echo $row['id']; ?>"
                       onclick="return confirm('Yakin ingin menghapus artikel ini?')">
                        Hapus
                    </a>
                </td>
            </tr>

        <?php endforeach; ?>

    <?php else: ?>

        <tr>
            <td colspan="5">
                <?php echo $keyword !== '' ? 'Artikel tidak ditemukan.' : 'Belum ada artikel.'; ?>
            </td>
        </tr>

    <?php endif; ?>

</table>