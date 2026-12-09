<?php require_once __DIR__ . '/../layouts/header.php'; ?>
<?php require_once __DIR__ . '/../layouts/sidebar.php'; ?>
<div class="col-md-10">
    <div class="card shadow">
        <div class="card-header <?= $mode === 'create' ? 'bg-success text-white' : 'bg-warning' ?>">
            <h4 class="mb-0"><?= $mode === 'create' ? 'THÊM LỚP HỌC' : 'CẬP NHẬT LỚP HỌC' ?></h4>
        </div>
        <div class="card-body">
            <?php if ($error): ?><div class="alert alert-danger"><?= htmlspecialchars($error) ?></div><?php endif; ?>
            <form method="post" action="index.php?action=class-<?= $mode ?><?= $mode === 'edit' ? '&id=' . urlencode($class['class_code']) : '' ?>">
                <div class="mb-3">
                    <label class="form-label">Mã lớp</label>
                    <input class="form-control" name="class_code" maxlength="15" required value="<?= htmlspecialchars($class['class_code']) ?>" <?= $mode === 'edit' ? 'readonly' : '' ?>>
                </div>
                <div class="mb-3">
                    <label class="form-label">Tên lớp</label>
                    <input class="form-control" name="class_name" maxlength="100" required value="<?= htmlspecialchars($class['class_name']) ?>">
                </div>
                <div class="mb-3">
                    <label class="form-label">Chuyên ngành</label>
                    <select class="form-select" name="major_code" required>
                        <option value="">-- Chọn chuyên ngành --</option>
                        <?php foreach ($majors as $major): ?>
                            <option value="<?= htmlspecialchars($major['major_code']) ?>" <?= $class['major_code'] === $major['major_code'] ? 'selected' : '' ?>><?= htmlspecialchars($major['major_name']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <button class="btn <?= $mode === 'create' ? 'btn-success' : 'btn-warning' ?>" type="submit">Lưu</button>
                <a class="btn btn-secondary" href="index.php?action=classes">Hủy</a>
            </form>
        </div>
    </div>
</div>
<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
