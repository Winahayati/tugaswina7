<?php
include_once __DIR__ . '/../config/Database.php';
include_once __DIR__ . '/../models/Mahasiswa.php';

class MahasiswaController {
    private $mahasiswa;

    public function __construct() {
        $database = new Database();
        $this->mahasiswa = new Mahasiswa($database->getConnection());
    }

    public function index() { return $this->mahasiswa->read(); }
    public function tambah($nama, $nim, $jurusan) { return $this->mahasiswa->create($nama, $nim, $jurusan); }
    public function detail($id) { return $this->mahasiswa->show($id); }
    public function ubah($id, $nama, $nim, $jurusan) { return $this->mahasiswa->update($id, $nama, $nim, $jurusan); }
    public function hapus($id) { return $this->mahasiswa->delete($id); }
}