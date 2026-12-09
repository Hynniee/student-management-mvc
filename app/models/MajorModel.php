<?php
// app/models/MajorModel.php
require_once __DIR__ . '/../../config/DataBase.php';
class MajorModel {
    public $major_code;
    public $major_name;
    private $db;
    public function __construct(DataBase $db) {
        $this->db = $db;
    }
    public function all() {
        $pdo = $this->db->getConnection();
        $stmt = $pdo->prepare("SELECT m.*, COUNT(c.class_code) AS class_count FROM majors m LEFT JOIN classes c ON c.major_code = m.major_code GROUP BY m.major_code, m.major_name ORDER BY m.major_name ASC");
        $stmt->execute();
        return $stmt->fetchAll();
    }
    public function findById($major_code) {
        $stmt = $this->db->getConnection()->prepare("SELECT * FROM majors WHERE major_code = :code LIMIT 1");
        $stmt->execute([':code' => $major_code]);
        return $stmt->fetch();
    }
    public function save($is_update = false) {
        $sql = $is_update
            ? "UPDATE majors SET major_name = :name WHERE major_code = :code"
            : "INSERT INTO majors (major_code, major_name) VALUES (:code, :name)";
        $stmt = $this->db->getConnection()->prepare($sql);
        $stmt->bindValue(':code', $this->major_code, PDO::PARAM_STR);
        $stmt->bindValue(':name', $this->major_name, PDO::PARAM_STR);
        return $stmt->execute();
    }
    public function classCount($major_code) {
        $stmt = $this->db->getConnection()->prepare("SELECT COUNT(*) FROM classes WHERE major_code = :code");
        $stmt->execute([':code' => $major_code]);
        return (int) $stmt->fetchColumn();
    }
    public function delete($major_code) {
        $stmt = $this->db->getConnection()->prepare("DELETE FROM majors WHERE major_code = :code");
        return $stmt->execute([':code' => $major_code]);
    }
}
