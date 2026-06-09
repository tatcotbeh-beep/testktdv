<?php $e = $editItem ?? []; ?>
<div class="container-fluid">
    <div class="row">
        <div class="col-md-12 d-flex justify-content-between align-items-center mb-3">
            <h2>Danh mục Hàng Hóa MISA</h2>
            <form class="d-flex" method="GET" action="<?= url('danhmuc/hang') ?>">
                <input class="form-control me-2" type="search" name="search" placeholder="Mã hoặc Tên..." value="<?= htmlspecialchars($search) ?>">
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
                    <?= $editItem ? 'Sửa Hàng Hóa MISA' : 'Thêm Hàng Hóa MISA' ?>
                </div>
                <div class="card-body">
                    <form method="POST" action="<?= url('danhmuc/hang', ['action' => $editItem ? 'edit' : 'add']) ?>">
                        <?php if ($editItem): ?>
                            <input type="hidden" name="id" value="<?= $editItem['id'] ?>">
                        <?php endif; ?>
                        <div class="mb-3">
                            <label class="form-label">Mã MISA *</label>
                            <input type="text" class="form-control" name="ma_misa" value="<?= htmlspecialchars($e['ma_misa'] ?? '') ?>" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Tên Hàng</label>
                            <input type="text" class="form-control" name="ten_hang" value="<?= htmlspecialchars($e['ten_hang'] ?? '') ?>">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Tính Chất</label>
                            <select class="form-select" name="tinh_chat">
                                <option value="Vật tư hàng hóa" <?= ($e['tinh_chat'] ?? '') === 'Vật tư hàng hóa' ? 'selected' : '' ?>>Vật tư hàng hóa</option>
                                <option value="Dịch vụ" <?= ($e['tinh_chat'] ?? '') === 'Dịch vụ' ? 'selected' : '' ?>>Dịch vụ</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Nhóm VT</label>
                            <input type="text" class="form-control" name="nhom_vt" value="<?= htmlspecialchars($e['nhom_vt'] ?? '') ?>">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">TK Kho</label>
                            <input type="text" class="form-control" name="tk_kho" value="<?= htmlspecialchars($e['tk_kho'] ?? '1561') ?>">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">TK Doanh Thu</label>
                            <input type="text" class="form-control" name="tk_doanh_thu" value="<?= htmlspecialchars($e['tk_doanh_thu'] ?? '5111') ?>">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">TK Chi Phí (Giá Vốn)</label>
                            <input type="text" class="form-control" name="tk_chi_phi" value="<?= htmlspecialchars($e['tk_chi_phi'] ?? '632') ?>">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">TK Chiết Khấu</label>
                            <input type="text" class="form-control" name="tk_chiet_khau" value="<?= htmlspecialchars($e['tk_chiet_khau'] ?? '') ?>">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Thuế suất GTGT (%)</label>
                            <input type="number" step="0.01" class="form-control" name="thue_suat_gtgt" value="<?= htmlspecialchars($e['thue_suat_gtgt'] ?? '10') ?>">
                        </div>
                        <button type="submit" class="btn btn-success w-100"><?= $editItem ? 'Cập Nhật' : 'Thêm Mới' ?></button>
                        <?php if ($editItem): ?>
                            <a href="<?= url('danhmuc/hang') ?>" class="btn btn-secondary w-100 mt-2">Hủy</a>
                        <?php endif; ?>
                    </form>
                </div>
            </div>
        </div>
        <div class="col-md-8">
            <div class="card">
                <div class="card-header bg-dark text-white">Danh Sách Hàng Hóa MISA (<?= count($list) ?> sản phẩm)</div>
                <div class="card-body table-responsive">
                    <table class="table table-bordered table-striped table-sm">
                        <thead>
                            <tr>
                                <th>Mã MISA</th><th>Tên Hàng</th><th>Tính Chất</th><th>TK Kho</th>
                                <th>TK DT</th><th>TK Giá Vốn</th><th>Thuế %</th><th>Hành động</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($list as $item): ?>
                                <tr>
                                    <td><strong><?= htmlspecialchars($item['ma_misa']) ?></strong></td>
                                    <td><?= htmlspecialchars($item['ten_hang']) ?></td>
                                    <td><?= htmlspecialchars($item['tinh_chat']) ?></td>
                                    <td><?= htmlspecialchars($item['tk_kho']) ?></td>
                                    <td><?= htmlspecialchars($item['tk_doanh_thu']) ?></td>
                                    <td><?= htmlspecialchars($item['tk_chi_phi']) ?></td>
                                    <td><?= htmlspecialchars($item['thue_suat_gtgt']) ?>%</td>
                                    <td>
                                        <a href="<?= url('danhmuc/hang', ['action' => 'edit_form', 'id' => $item['id']]) ?>" class="btn btn-sm btn-primary">Sửa</a>
                                        <a href="<?= url('danhmuc/hang', ['action' => 'delete', 'id' => $item['id']]) ?>" class="btn btn-sm btn-danger" onclick="return confirm('Xóa mặt hàng này?')">Xóa</a>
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
