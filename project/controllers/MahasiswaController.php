<?php
require_once __DIR__ . '/../models/MahasiswaModel.php';

class MahasiswaController {
    private $model;

    public function __construct() {
        $this->model = new MahasiswaModel();
    }

    public function index() {
        $dataMahasiswa = $this->model->getAll();
        include __DIR__ . '/../views/v_daftar_mahasiswa.php';
    }

    public function tambah() {
        include __DIR__ . '/../views/v_tambah_mahasiswa.php';
    }

    public function simpan() {
        $nim = trim($_POST['nim']);
        $nama = trim($_POST['nama']);
        $jurusan = trim($_POST['jurusan']);

        if (empty($nim) || empty($nama) || empty($jurusan)) {
            $pesan = "Semua field wajib diisi!";
            $status = "error";
        } elseif ($this->model->nimExists($nim)) {
            $pesan = "NIM sudah terdaftar!";
            $status = "error";
        } else {
            $this->model->insert($nim, $nama, $jurusan);
            $pesan = "Data mahasiswa berhasil ditambahkan!";
            $status = "success";
        }

        include __DIR__ . '/../views/v_alert.php';
    }

    public function edit($id) {
        $mhs = $this->model->getById($id);
        include __DIR__ . '/../views/v_edit_mahasiswa.php';
    }

    public function update($id) {
        $nim = trim($_POST['nim']);
        $nama = trim($_POST['nama']);
        $jurusan = trim($_POST['jurusan']);

        if (empty($nim) || empty($nama) || empty($jurusan)) {
            $pesan = "Semua field wajib diisi!";
            $status = "error";
        } elseif ($this->model->nimExists($nim, $id)) {
            $pesan = "NIM sudah digunakan oleh mahasiswa lain!";
            $status = "error";
        } else {
            $this->model->update($id, $nim, $nama, $jurusan);
            $pesan = "Data mahasiswa berhasil diperbarui!";
            $status = "success";
        }

        include __DIR__ . '/../views/v_alert.php';
    }

    public function hapus($id) {
        $this->model->delete($id);
        $pesan = "Data mahasiswa berhasil dihapus!";
        $status = "success";
        include __DIR__ . '/../views/v_alert.php';
    }
}
?>
