<?php
$currentAction = $_GET['action'] ?? 'students';
$studentActive = $currentAction === 'students' || strpos($currentAction, 'student-') === 0;
$classActive = $currentAction === 'classes' || strpos($currentAction, 'class-') === 0;
$majorActive = $currentAction === 'majors' || strpos($currentAction, 'major-') === 0;
?>
<aside class="col-md-3 mb-4">
    <div class="card shadow-sm">
        <div class="card-header fw-bold py-2">DANH MỤC QUẢN LÝ</div>
        <nav class="list-group list-group-flush" aria-label="Menu quản lý">
            <a href="index.php?action=students" class="list-group-item list-group-item-action py-2 <?= $studentActive ? 'active' : '' ?>">Quản lý sinh viên</a>
            <a href="index.php?action=classes" class="list-group-item list-group-item-action py-2 <?= $classActive ? 'active' : '' ?>">Quản lý lớp học</a>
            <a href="index.php?action=majors" class="list-group-item list-group-item-action py-2 <?= $majorActive ? 'active' : '' ?>">Quản lý chuyên ngành</a>
        </nav>
    </div>

    <?php if ($studentActive && !empty($classes)): ?>
        <div class="card shadow-sm mt-2">
            <div class="card-body p-2">
                <form method="get" action="index.php">
                    <input type="hidden" name="action" value="students">
                    <label for="sidebar-class-filter" class="form-label small fw-bold mb-1">Lọc sinh viên theo lớp</label>
                    <div class="input-group input-group-sm">
                        <select id="sidebar-class-filter" name="class_code" class="form-select" aria-label="Chọn lớp để lọc">
                            <option value="">Tất cả lớp</option>
                            <?php foreach ($classes as $class): ?>
                                <option value="<?= htmlspecialchars($class['class_code']) ?>" <?= (($_GET['class_code'] ?? '') === $class['class_code']) ? 'selected' : '' ?>><?= htmlspecialchars($class['class_code'] . ' · ' . $class['class_name']) ?></option>
                            <?php endforeach; ?>
                        </select>
                        <button class="btn btn-outline-primary" type="submit">Lọc</button>
                    </div>
                </form>
            </div>
        </div>
    <?php endif; ?>
</aside>
