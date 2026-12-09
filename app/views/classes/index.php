<?php require_once __DIR__ . '/../layouts/header.php'; ?>
<?php require_once __DIR__ . '/../layouts/sidebar.php'; ?>
<div class="col-md-9">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4>QUẢN LÝ LỚP HỌC</h4>
        <?php if ($_SESSION['user']['role'] === 'admin'): ?>
            <a href="index.php?action=class-create" class="btn btn-success">+ Thêm lớp</a>
        <?php endif; ?>
    </div>
    <?php if (!empty($_SESSION['class_error'])): ?>
        <div class="alert alert-warning"><?= htmlspecialchars($_SESSION['class_error']); unset($_SESSION['class_error']); ?></div>
    <?php endif; ?>
    <div class="table-responsive">
        <table class="table table-striped table-hover border align-middle text-nowrap">
            <thead class="table-dark"><tr><th>Mã lớp</th><th>Tên lớp</th><th>Chuyên ngành</th><th class="text-center text-nowrap">Thao tác</th></tr></thead>
            <tbody>
            <?php if (!$classes): ?><tr><td colspan="4" class="text-center text-muted">Chưa có lớp học.</td></tr>
            <?php else: foreach ($classes as $class): ?>
                <tr>
                    <td><strong><?= htmlspecialchars($class['class_code']) ?></strong></td>
                    <td><?= htmlspecialchars($class['class_name']) ?></td>
                    <td><?= htmlspecialchars($class['major_name']) ?></td>
                    <td class="text-center text-nowrap">
                        <a class="btn btn-info btn-sm" href="index.php?action=students&class_code=<?= urlencode($class['class_code']) ?>">Sinh viên</a>
                        <?php if ($_SESSION['user']['role'] === 'admin'): ?>
                            <a class="btn btn-warning btn-sm" href="index.php?action=class-edit&id=<?= urlencode($class['class_code']) ?>">Sửa</a>
                            <form class="d-inline" method="post" action="index.php?action=class-delete&id=<?= urlencode($class['class_code']) ?>" onsubmit="return confirm('Xóa lớp này? Chỉ lớp chưa có sinh viên mới được xóa.');">
                                <button class="btn btn-danger btn-sm" type="submit">Xóa</button>
                            </form>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endforeach; endif; ?>
            </tbody>
        </table>
    </div>
</div>
<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
