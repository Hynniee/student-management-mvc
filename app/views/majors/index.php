<?php require_once __DIR__ . '/../layouts/header.php'; ?>
<?php require_once __DIR__ . '/../layouts/sidebar.php'; ?>
<main class="col-md-10">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4>QUẢN LÝ CHUYÊN NGÀNH</h4>
        <?php if ($_SESSION['user']['role'] === 'admin'): ?>
            <a href="index.php?action=major-create" class="btn btn-success">+ Thêm chuyên ngành</a>
        <?php endif; ?>
    </div>
    <?php if (!empty($_SESSION['major_error'])): ?>
        <div class="alert alert-warning"><?= htmlspecialchars($_SESSION['major_error']); unset($_SESSION['major_error']); ?></div>
    <?php endif; ?>
    <div class="table-responsive">
        <table class="table table-striped table-hover border align-middle management-table">
            <thead class="table-dark"><tr><th>Mã chuyên ngành</th><th>Tên chuyên ngành</th><th>Số lớp</th><th class="text-center text-nowrap">Thao tác</th></tr></thead>
            <tbody>
            <?php if (!$majors): ?><tr><td colspan="4" class="text-center text-muted">Chưa có chuyên ngành.</td></tr>
            <?php else: foreach ($majors as $major): ?>
                <tr>
                    <td><strong><?= htmlspecialchars($major['major_code']) ?></strong></td>
                    <td><?= htmlspecialchars($major['major_name']) ?></td>
                    <td><?= (int) $major['class_count'] ?></td>
                    <td class="text-center text-nowrap">
                        <div class="table-actions">
                        <?php if ($_SESSION['user']['role'] === 'admin'): ?>
                            <a class="btn btn-warning btn-sm" href="index.php?action=major-edit&amp;id=<?= urlencode($major['major_code']) ?>">Sửa</a>
                            <?php if ((int) $major['class_count'] === 0): ?>
                                <form class="d-inline table-action-form" method="post" action="index.php?action=major-delete&amp;id=<?= urlencode($major['major_code']) ?>" onsubmit="return confirm('Xóa chuyên ngành này?');">
                                    <button class="btn btn-danger btn-sm" type="submit">Xóa</button>
                                </form>
                            <?php endif; ?>
                        <?php else: ?>
                            <span class="text-muted">Chỉ xem</span>
                        <?php endif; ?>
                        </div>
                    </td>
                </tr>
            <?php endforeach; endif; ?>
            </tbody>
        </table>
    </div>
</main>
<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
