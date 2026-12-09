<?php
// app/controllers/MajorController.php
require_once __DIR__ . '/../../config/DataBase.php';
require_once __DIR__ . '/../models/MajorModel.php';

class MajorController {
    private $majorModel;

    public function __construct() {
        if (session_status() === PHP_SESSION_NONE) session_start();
        if (!isset($_SESSION['user'])) {
            header('Location: index.php?action=login');
            exit();
        }
        $this->majorModel = new MajorModel(new DataBase());
    }

    private function requireAdmin() {
        if ($_SESSION['user']['role'] !== 'admin') {
            http_response_code(403);
            die('<h3 style="text-align:center">Truy cập bị từ chối: Bạn không có quyền quản lý chuyên ngành.</h3>');
        }
    }

    public function index() {
        $majors = $this->majorModel->all();
        require __DIR__ . '/../views/majors/index.php';
    }

    public function create() {
        $this->requireAdmin();
        $major = ['major_code' => '', 'major_name' => ''];
        $error = '';
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $major['major_code'] = strtoupper(trim($_POST['major_code'] ?? ''));
            $major['major_name'] = trim($_POST['major_name'] ?? '');
            if ($major['major_code'] === '' || $major['major_name'] === '') {
                $error = 'Vui lòng nhập đầy đủ thông tin chuyên ngành.';
            } elseif ($this->majorModel->findById($major['major_code'])) {
                $error = 'Mã chuyên ngành đã tồn tại.';
            } else {
                $this->majorModel->major_code = $major['major_code'];
                $this->majorModel->major_name = $major['major_name'];
                try {
                    $this->majorModel->save();
                    header('Location: index.php?action=majors');
                    exit();
                } catch (PDOException $e) {
                    $error = 'Không thể thêm chuyên ngành. Hãy kiểm tra lại dữ liệu.';
                }
            }
        }
        $mode = 'create';
        require __DIR__ . '/../views/majors/form.php';
    }

    public function edit($id) {
        $this->requireAdmin();
        $record = $this->majorModel->findById($id);
        if (!$record) { header('Location: index.php?action=majors'); exit(); }
        $major = $record;
        $error = '';
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $major['major_name'] = trim($_POST['major_name'] ?? '');
            if ($major['major_name'] === '') {
                $error = 'Vui lòng nhập tên chuyên ngành.';
            } else {
                $this->majorModel->major_code = $record['major_code'];
                $this->majorModel->major_name = $major['major_name'];
                try {
                    $this->majorModel->save(true);
                    header('Location: index.php?action=majors');
                    exit();
                } catch (PDOException $e) {
                    $error = 'Không thể cập nhật chuyên ngành.';
                }
            }
        }
        $mode = 'edit';
        require __DIR__ . '/../views/majors/form.php';
    }

    public function delete($id) {
        $this->requireAdmin();
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            header('Allow: POST');
            exit('Phương thức không được hỗ trợ.');
        }
        if ($this->majorModel->classCount($id) > 0) {
            $_SESSION['major_error'] = 'Không thể xóa chuyên ngành đang có lớp trực thuộc.';
        } else {
            $this->majorModel->delete($id);
        }
        header('Location: index.php?action=majors');
        exit();
    }
}
