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
            <a href="index.php?action=students" class="list-group-item list-group-item-action <?= $studentActive ? 'active' : '' ?>">Quản lý sinh viên</a>
            <a href="index.php?action=classes" class="list-group-item list-group-item-action <?= $classActive ? 'active' : '' ?>">Quản lý lớp học</a>
            <a href="index.php?action=majors" class="list-group-item list-group-item-action <?= $majorActive ? 'active' : '' ?>">Quản lý chuyên ngành</a>
        </nav>
    </div>

    <?php if ($studentActive && !empty($classes)): ?>
        <div class="card shadow-sm mt-3">
            <div class="card-header bg-secondary text-white fw-bold">LỌC THEO LỚP</div>
            <nav class="list-group list-group-flush" aria-label="Lọc sinh viên theo lớp">
                <?php foreach ($classes as $class): ?>
                    <a href="index.php?action=students&amp;class_code=<?= urlencode($class['class_code']) ?>"
                       class="list-group-item list-group-item-action d-flex justify-content-between align-items-center <?= (($_GET['class_code'] ?? '') === $class['class_code']) ? 'fw-bold text-primary bg-light' : '' ?>">
                        <span><?= htmlspecialchars($class['class_name']) ?></span>
                        <span class="badge bg-secondary rounded-pill"><?= htmlspecialchars($class['class_code']) ?></span>
                    </a>
                <?php endforeach; ?>
            </nav>
        </div>
    <?php endif; ?>
</aside>
