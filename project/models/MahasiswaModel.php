<?php
require_once __DIR__ . '/../config/Database.php';

class MahasiswaModel {
    private $conn;

    public function __construct() {
        $database = new Database();
        $this->conn = $database->getConnection();
    }

    public function getAll() {
        $result = $this->conn->query("SELECT * FROM mahasiswa ORDER BY id DESC");
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    public function getById($id) {
        $stmt = $this->conn->prepare("SELECT * FROM mahasiswa WHERE id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }

    public function nimExists($nim, $excludeId = null) {
        $sql = "SELECT id FROM mahasiswa WHERE nim = ?";
        if ($excludeId) $sql .= " AND id != ?";
        $stmt = $this->conn->prepare($sql);
        if ($excludeId)
            $stmt->bind_param("si", $nim, $excludeId);
        else
            $stmt->bind_param("s", $nim);
        $stmt->execute();
        return $stmt->get_result()->num_rows > 0;
    }

    public function insert($nim, $nama, $jurusan) {
        $stmt = $this->conn->prepare("INSERT INTO mahasiswa (nim, nama, jurusan) VALUES (?, ?, ?)");
        $stmt->bind_param("sss", $nim, $nama, $jurusan);
        return $stmt->execute();
    }

    public function update($id, $nim, $nama, $jurusan) {
        $stmt = $this->conn->prepare("UPDATE mahasiswa SET nim=?, nama=?, jurusan=? WHERE id=?");
        $stmt->bind_param("sssi", $nim, $nama, $jurusan, $id);
        return $stmt->execute();
    }

    public function delete($id) {
        $stmt = $this->conn->prepare("DELETE FROM mahasiswa WHERE id=?");
        $stmt->bind_param("i", $id);
        return $stmt->execute();
    }
}
?>
