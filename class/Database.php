<?php

class Database
{
    protected $conn;

    public function __construct()
    {
        require __DIR__ . '/../config.php';

        $this->conn = new mysqli(
            $config["host"],
            $config["username"],
            $config["password"],
            $config["db_name"]
        );

        if ($this->conn->connect_error) {
            throw new RuntimeException("Koneksi database gagal.");
        }

        $this->conn->set_charset("utf8mb4");
    }

    // Menampilkan semua artikel
    public function getAllArticles()
    {
        $sql = "SELECT * FROM artikel ORDER BY id DESC";
        $result = $this->conn->query($sql);

        return $result->fetch_all(MYSQLI_ASSOC);
    }

    // Menambahkan artikel
    public function insertArticle($judul, $isi)
    {
        $stmt = $this->conn->prepare(
            "INSERT INTO artikel (judul, isi) VALUES (?, ?)"
        );

        $stmt->bind_param("ss", $judul, $isi);

        return $stmt->execute();
    }

    // Mengambil satu artikel berdasarkan ID
    public function getArticleById($id)
    {
        $stmt = $this->conn->prepare(
            "SELECT * FROM artikel WHERE id = ?"
        );

        $stmt->bind_param("i", $id);
        $stmt->execute();

        $result = $stmt->get_result();

        return $result->fetch_assoc();
    }

    // Mengubah artikel
    public function updateArticle($id, $judul, $isi)
    {
        $stmt = $this->conn->prepare(
            "UPDATE artikel SET judul = ?, isi = ? WHERE id = ?"
        );

        $stmt->bind_param("ssi", $judul, $isi, $id);

        return $stmt->execute();
    }

    // Menghapus artikel
    public function deleteArticle($id)
    {
        $stmt = $this->conn->prepare(
            "DELETE FROM artikel WHERE id = ?"
        );

        $stmt->bind_param("i", $id);

        return $stmt->execute();
    }

    // Mencari artikel berdasarkan judul
    public function searchArticles($keyword)
    {
        $stmt = $this->conn->prepare(
            "SELECT * FROM artikel
             WHERE judul LIKE ?
             ORDER BY id DESC"
        );

        $search = "%" . $keyword . "%";

        $stmt->bind_param("s", $search);
        $stmt->execute();

        $result = $stmt->get_result();

        return $result->fetch_all(MYSQLI_ASSOC);
    }

    // Menutup koneksi
    public function close()
    {
        $this->conn->close();
    }
}

?>