<?php

require_once __DIR__ . "/../model/Buku.php";

class BukuController
{
    private $model;

    public function __construct()
    {
        $this->model = new Buku();
    }

    public function index()
    {
        return $this->model->getAll();
    }

    public function detail($id)
    {
        return $this->model->getById($id);
    }

    public function tambah($judul,$pengarang,$tahun,$penerbit,$kategori,$cover)
    {
        return $this->model->insert(
            $judul,
            $pengarang,
            $tahun,
            $penerbit,
            $kategori,
            $cover
        );
    }

    public function edit($id,$judul,$pengarang,$tahun,$penerbit,$kategori)
    {
        return $this->model->update(
            $id,
            $judul,
            $pengarang,
            $tahun,
            $penerbit,
            $kategori
        );
    }

    public function hapus($id)
    {
        return $this->model->delete($id);
    }

    public function total()
    {
        return $this->model->total();
    }

    public function kategori()
    {
        return $this->model->totalKategori();
    }
}