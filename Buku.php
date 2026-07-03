<?php

require_once __DIR__ . "/../config/Database.php";

class Buku extends Database
{
    // Menampilkan semua data buku
    public function getAll()
    {
        return $this->conn->query("SELECT * FROM buku ORDER BY id DESC");
    }

    // Menampilkan satu data berdasarkan ID
    public function getById($id)
    {
        return $this->conn->query("SELECT * FROM buku WHERE id='$id'");
    }

    // Menambah buku
    public function insert($judul, $pengarang, $tahun, $penerbit, $kategori, $cover)
    {
        return $this->conn->query("
            INSERT INTO buku
            (judul,pengarang,tahun,penerbit,kategori,cover)
            VALUES
            ('$judul','$pengarang','$tahun','$penerbit','$kategori','$cover')
        ");
    }

    // Mengubah buku
    public function update($id, $judul, $pengarang, $tahun, $penerbit, $kategori)
    {
        return $this->conn->query("
            UPDATE buku
            SET
            judul='$judul',
            pengarang='$pengarang',
            tahun='$tahun',
            penerbit='$penerbit',
            kategori='$kategori'
            WHERE id='$id'
        ");
    }

    // Menghapus buku
    public function delete($id)
    {
        return $this->conn->query("DELETE FROM buku WHERE id='$id'");
    }

    // Total buku
    public function total()
    {
        $q = $this->conn->query("SELECT COUNT(*) AS total FROM buku");
        return $q->fetch_assoc();
    }

    // Total kategori
    public function totalKategori()
    {
        $q = $this->conn->query("SELECT COUNT(DISTINCT kategori) AS total FROM buku");
        return $q->fetch_assoc();
    }

    // Total user
    public function totalUser()
    {
        $q = $this->conn->query("SELECT COUNT(*) AS total FROM users");
        return $q->fetch_assoc();
    }

    // Buku terbaru
    public function bukuTerbaru()
    {
        return $this->conn->query("
            SELECT *
            FROM buku
            ORDER BY id DESC
            LIMIT 5
        ");
    }
}