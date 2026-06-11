<?php $e = $editItem ?? []; ?>
<div class="container-fluid">
    <div class="row">
        <div class="col-md-12 d-flex justify-content-between align-items-center mb-3">
            <h2>Danh mục Khách Hàng</h2>
            <form class="d-flex" method="GET" action="<?= \MisaImport\Core\Application::basePath() ?>/index.php">
                <input type="hidden" name="route" value="danhmuc/khachhang">
                <input class="form-control me-2" type="search" name="search" placeholder="Mã, Tên hoặc MST..." value="<?= htmlspecialchars($search) ?>">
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

    <div class="row">
        <div class="col-md-4">
            <div class="card">
                <div class="card-header bg-primary text-white">
                    <?= $editItem ? 'Sửa Khách Hàng' : 'Thêm Khách Hàng' ?>
                </div>
                <div class="card-body">
                    <form method="POST" action="<?= url('danhmuc/khachhang', ['action' => $editItem ? 'edit' : 'add']) ?>">
                        <?php if ($editItem): ?>
                            <input type="hidden" name="old_ma_kh" value="<?= htmlspecialchars($editItem['ma_kh']) ?>">
                        <?php endif; ?>
                        <div class="mb-3">
                            <label class="form-label">Mã khách hàng *</label>
                            <input type="text" class="form-control" name="ma_kh" value="<?= htmlspecialchars($e['ma_kh'] ?? '') ?>" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Tên khách hàng</label>
                            <input type="text" class="form-control" name="ten_kh" value="<?= htmlspecialchars($e['ten_kh'] ?? '') ?>">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Loại</label>
                            <select class="form-select" name="loai">
                                <option value="to_chuc" <?= ($e['loai'] ?? '') === 'to_chuc' ? 'selected' : '' ?>>Tổ chức</option>
                                <option value="ca_nhan" <?= ($e['loai'] ?? '') === 'ca_nhan' ? 'selected' : '' ?>>Cá nhân</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Mã Số Thuế</label>
                            <input type="text" class="form-control" name="ma_so_thue" value="<?= htmlspecialchars($e['ma_so_thue'] ?? '') ?>">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Địa Chỉ</label>
                            <textarea class="form-control" name="dia_chi" rows="3"><?= htmlspecialchars($e['dia_chi'] ?? '') ?></textarea>
                        </div>
                        <button type="submit" class="btn btn-success w-100"><?= $editItem ? 'Cập Nhật' : 'Thêm Mới' ?></button>
                        <?php if ($editItem): ?>
                            <a href="<?= url('danhmuc/khachhang') ?>" class="btn btn-secondary w-100 mt-2">Hủy</a>
                        <?php endif; ?>
                    </form>
                </div>
            </div>
        </div>
        <div class="col-md-8">
            <div class="card">
                <div class="card-header bg-dark text-white">Danh Sách Khách Hàng (<?= count($list) ?>)</div>
                <div class="card-body table-responsive">
                    <table class="table table-bordered table-striped table-sm">
                        <thead>
                            <tr>
                                <th>Mã KH</th><th>Tên Khách Hàng</th><th>Loại</th><th>Mã Số Thuế</th><th>Địa Chỉ</th><th>Hành động</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($list as $item): ?>
                                <tr>
                                    <td><strong><?= htmlspecialchars($item['ma_kh']) ?></strong></td>
                                    <td><?= htmlspecialchars($item['ten_kh']) ?></td>
                                    <td><?= $item['loai'] === 'to_chuc' ? 'Tổ chức' : 'Cá nhân' ?></td>
                                    <td><?= htmlspecialchars($item['ma_so_thue']) ?></td>
                                    <td><?= htmlspecialchars($item['dia_chi']) ?></td>
                                    <td>
                                        <a href="<?= url('danhmuc/khachhang', ['action' => 'edit_form', 'ma_kh' => $item['ma_kh']]) ?>" class="btn btn-sm btn-primary">Sửa</a>
                                        <a href="<?= url('danhmuc/khachhang', ['action' => 'delete', 'ma_kh' => $item['ma_kh']]) ?>" class="btn btn-sm btn-danger" onclick="return confirm('Xóa khách hàng này?')">Xóa</a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
