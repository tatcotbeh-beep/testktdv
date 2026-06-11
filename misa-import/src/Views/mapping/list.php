<div class="container-fluid">
    <div class="row mb-3">
        <div class="col-md-12 d-flex justify-content-between align-items-center">
            <h2>Ánh Xạ Tên Hàng (Vsign &rarr; MISA)</h2>
            <div>
                <a href="<?= url('mapping/edit') ?>" class="btn btn-success">Thêm Ánh Xạ Mới</a>
            </div>
        </div>
    </div>

    <div class="row mb-3">
        <div class="col-md-6">
            <form class="d-flex" method="GET" action="<?= \MisaImport\Core\Application::basePath() ?>/index.php">
                <input type="hidden" name="route" value="mapping/list">
                <input class="form-control me-2" type="search" name="search" placeholder="Tên hàng Vsign hoặc mã MISA..." value="<?= htmlspecialchars($search) ?>">
                <button class="btn btn-outline-success" type="submit">Tìm</button>
            </form>
        </div>
    </div>

    <?php if ($success): ?>
        <div class="alert alert-success"><?= htmlspecialchars($success) ?></div>
    <?php endif; ?>
    <?php if ($error): ?>
        <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <div class="card">
        <div class="card-header bg-dark text-white">Danh sách ánh xạ (<?= count($list) ?> bản ghi)</div>
        <div class="card-body table-responsive">
            <table class="table table-bordered table-striped">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Tên hàng từ Hóa đơn (Vsign)</th>
                        <th>ĐVT</th>
                        <th>Mã MISA ánh xạ</th>
                        <th>Tên hàng MISA tương ứng</th>
                        <th>Hành động</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($list)): ?>
                        <tr><td colspan="6" class="text-center">Chưa có ánh xạ nào.</td></tr>
                    <?php endif; ?>
                    <?php foreach ($list as $item): ?>
                        <tr>
                            <td><?= $item['id'] ?></td>
                            <td><strong><?= htmlspecialchars($item['ten_hang_vsign']) ?></strong></td>
                            <td><?= htmlspecialchars($item['dvt'] ?? '') ?></td>
                            <td><span class="badge bg-info text-dark"><?= htmlspecialchars($item['ma_misa']) ?></span></td>
                            <td><?= htmlspecialchars($item['ten_hang_misa'] ?? 'Chưa cập nhật danh mục MISA') ?></td>
                            <td>
                                <a href="<?= url('mapping/edit', ['id' => $item['id']]) ?>" class="btn btn-sm btn-primary">Sửa</a>
                                <a href="<?= url('mapping/list', ['action' => 'delete', 'id' => $item['id']]) ?>" class="btn btn-sm btn-danger" onclick="return confirm('Xóa ánh xạ này?')">Xóa</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
