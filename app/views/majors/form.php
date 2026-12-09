<?php require_once __DIR__ . '/../layouts/header.php'; ?>
<?php require_once __DIR__ . '/../layouts/sidebar.php'; ?>
<main class="col-md-10">
    <div class="card shadow">
        <div class="card-header <?= $mode === 'create' ? 'bg-success text-white' : 'bg-warning' ?>">
            <h4 class="mb-0"><?= $mode === 'create' ? 'THÊM CHUYÊN NGÀNH' : 'CẬP NHẬT CHUYÊN NGÀNH' ?></h4>
        </div>
        <div class="card-body">
            <?php if ($error): ?><div class="alert alert-danger"><?= htmlspecialchars($error) ?></div><?php endif; ?>
            <form method="post" action="index.php?action=major-<?= $mode ?><?= $mode === 'edit' ? '&amp;id=' . urlencode($major['major_code']) : '' ?>">
                <div class="mb-3">
                    <label class="form-label">Mã chuyên ngành</label>
                    <input class="form-control" name="major_code" maxlength="5" required value="<?= htmlspecialchars($major['major_code']) ?>" <?= $mode === 'edit' ? 'readonly' : '' ?>>
                </div>
                <div class="mb-3">
                    <label class="form-label">Tên chuyên ngành</label>
                    <input class="form-control" name="major_name" maxlength="100" required value="<?= htmlspecialchars($major['major_name']) ?>">
                </div>
                <button class="btn <?= $mode === 'create' ? 'btn-success' : 'btn-warning' ?>" type="submit">Lưu</button>
                <a class="btn btn-secondary" href="index.php?action=majors">Hủy</a>
            </form>
        </div>
    </div>
</main>
<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
