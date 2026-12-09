<?php
$currentAction = $_GET['action'] ?? 'students';
$studentActive = $currentAction === 'students' || strpos($currentAction, 'student-') === 0;
$classActive = $currentAction === 'classes' || strpos($currentAction, 'class-') === 0;
$majorActive = $currentAction === 'majors' || strpos($currentAction, 'major-') === 0;
?>
<aside class="col-md-2 mb-4">
    <div class="card shadow-sm">
        <div class="card-header fw-bold text-nowrap px-2 sidebar-heading">DANH MỤC QUẢN LÝ</div>
        <nav class="list-group list-group-flush" aria-label="Menu quản lý">
            <a href="index.php?action=majors" class="list-group-item list-group-item-action <?= $majorActive ? 'active' : '' ?>">Quản lý chuyên ngành</a>
            <a href="index.php?action=classes" class="list-group-item list-group-item-action <?= $classActive ? 'active' : '' ?>">Quản lý lớp học</a>
            <a href="index.php?action=students" class="list-group-item list-group-item-action <?= $studentActive ? 'active' : '' ?>">Quản lý sinh viên</a>
        </nav>
    </div>

    <?php if ($studentActive && !empty($classes)): ?>
        <div class="card shadow-sm mt-3">
            <div class="card-body p-2">
                <form method="get" action="index.php">
                    <input type="hidden" name="action" value="students">
                    <label for="sidebar-class-filter" class="form-label small fw-bold mb-1">LỌC THEO LỚP</label>
                    <select id="sidebar-class-filter" name="class_code" class="form-select form-select-sm" aria-label="Chọn lớp để lọc sinh viên" onchange="this.form.submit()">
                        <option value="">Tất cả lớp</option>
                        <?php foreach ($classes as $class): ?>
                            <option value="<?= htmlspecialchars($class['class_code']) ?>" <?= (($_GET['class_code'] ?? '') === $class['class_code']) ? 'selected' : '' ?>><?= htmlspecialchars($class['class_code'] . ' · ' . $class['class_name']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </form>
            </div>
        </div>
    <?php endif; ?>
</aside>
