<?php
// app/controllers/ClassController.php
require_once __DIR__ . '/../../config/DataBase.php';
require_once __DIR__ . '/../models/ClassModel.php';
require_once __DIR__ . '/../models/MajorModel.php';

class ClassController {
    private $classModel;
    private $majorModel;

    public function __construct() {
        if (session_status() === PHP_SESSION_NONE) session_start();
        if (!isset($_SESSION['user'])) {
            header('Location: index.php?action=login');
            exit();
        }
        $db = new DataBase();
        $this->classModel = new ClassModel($db);
        $this->majorModel = new MajorModel($db);
    }

    private function requireAdmin() {
        if ($_SESSION['user']['role'] !== 'admin') {
            http_response_code(403);
            die('<h3 style="text-align:center">Truy cập bị từ chối: Bạn không có quyền quản lý lớp.</h3>');
        }
    }

    public function index() {
        $classes = $this->classModel->all();
        require_once __DIR__ . '/../views/classes/index.php';
    }

    public function create() {
        $this->requireAdmin();
        $error = '';
        $class = ['class_code' => '', 'class_name' => '', 'major_code' => ''];
        $majors = $this->majorModel->all();
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $class['class_code'] = strtoupper(trim($_POST['class_code'] ?? ''));
            $class['class_name'] = trim($_POST['class_name'] ?? '');
            $class['major_code'] = trim($_POST['major_code'] ?? '');
            if ($class['class_code'] === '' || $class['class_name'] === '' || $class['major_code'] === '') {
                $error = 'Vui lòng nhập đầy đủ thông tin lớp.';
            } elseif ($this->classModel->findById($class['class_code'])) {
                $error = 'Mã lớp đã tồn tại.';
            } else {
                $this->classModel->class_code = $class['class_code'];
                $this->classModel->class_name = $class['class_name'];
                $this->classModel->major_code = $class['major_code'];
                try {
                    $this->classModel->save();
                    header('Location: index.php?action=classes');
                    exit();
                } catch (PDOException $e) {
                    $error = 'Không thể thêm lớp. Vui lòng kiểm tra mã ngành.';
                }
            }
        }
        $mode = 'create';
        require __DIR__ . '/../views/classes/form.php';
    }

    public function edit($id) {
        $this->requireAdmin();
        $record = $this->classModel->findById($id);
        if (!$record) { header('Location: index.php?action=classes'); exit(); }
        $class = $record;
        $error = '';
        $majors = $this->majorModel->all();
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $class['class_name'] = trim($_POST['class_name'] ?? '');
            $class['major_code'] = trim($_POST['major_code'] ?? '');
            if ($class['class_name'] === '' || $class['major_code'] === '') {
                $error = 'Vui lòng nhập đầy đủ thông tin lớp.';
            } else {
                $this->classModel->class_code = $record['class_code'];
                $this->classModel->class_name = $class['class_name'];
                $this->classModel->major_code = $class['major_code'];
                try {
                    $this->classModel->save(true);
                    header('Location: index.php?action=classes');
                    exit();
                } catch (PDOException $e) {
                    $error = 'Không thể cập nhật lớp. Vui lòng kiểm tra mã ngành.';
                }
            }
        }
        $mode = 'edit';
        require __DIR__ . '/../views/classes/form.php';
    }

    public function delete($id) {
        $this->requireAdmin();
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            header('Allow: POST');
            exit('Phương thức không được hỗ trợ.');
        }
        if ($this->classModel->studentCount($id) > 0) {
            $_SESSION['class_error'] = 'Không thể xóa lớp đang có sinh viên. Hãy chuyển sinh viên sang lớp khác trước.';
        } else {
            $this->classModel->delete($id);
        }
        header('Location: index.php?action=classes');
        exit();
    }
}
