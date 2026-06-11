<?php $e = $editItem ?? []; ?>
<div class="container-fluid">
    <div class="row">
        <div class="col-md-12 d-flex justify-content-between align-items-center mb-3">
            <h2>Danh mục Hàng Hóa MISA</h2>
            <form class="d-flex" method="GET" action="<?= \MisaImport\Core\Application::basePath() ?>/index.php">
                <input type="hidden" name="route" value="danhmuc/hang">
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
        <!-- Form Add/Edit (Full width, grid layout to optimize space) -->
        <div class="col-md-12 mb-4">
            <div class="card">
                <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center py-2">
                    <span class="fw-bold"><i class="bi bi-pencil-square me-1"></i> <?= $editItem ? 'Sửa Hàng Hóa MISA' : 'Thêm Hàng Hóa MISA' ?></span>
                    <?php if ($editItem): ?>
                        <span class="badge bg-warning text-dark">Đang chỉnh sửa: <?= htmlspecialchars($editItem['ma_misa']) ?></span>
                    <?php endif; ?>
                </div>
                <div class="card-body py-3">
                    <form method="POST" action="<?= url('danhmuc/hang', ['action' => $editItem ? 'edit' : 'add']) ?>">
                        <?php if ($editItem): ?>
                            <input type="hidden" name="id" value="<?= $editItem['id'] ?>">
                        <?php endif; ?>
                        <div class="row g-3">
                            <div class="col-xl-3 col-md-4 col-sm-6">
                                <label class="form-label mb-1 small fw-semibold">Mã MISA *</label>
                                <input type="text" class="form-control form-control-sm" name="ma_misa" value="<?= htmlspecialchars($e['ma_misa'] ?? '') ?>" required>
                            </div>
                            <div class="col-xl-6 col-md-5 col-sm-6">
                                <label class="form-label mb-1 small fw-semibold">Tên Hàng</label>
                                <input type="text" class="form-control form-control-sm" name="ten_hang" value="<?= htmlspecialchars($e['ten_hang'] ?? '') ?>">
                            </div>
                            <div class="col-xl-3 col-md-3 col-sm-6">
                                <label class="form-label mb-1 small fw-semibold">Tính Chất</label>
                                <select class="form-select form-select-sm" name="tinh_chat">
                                    <option value="Vật tư hàng hóa" <?= ($e['tinh_chat'] ?? '') === 'Vật tư hàng hóa' ? 'selected' : '' ?>>Vật tư hàng hóa</option>
                                    <option value="Dịch vụ" <?= ($e['tinh_chat'] ?? '') === 'Dịch vụ' ? 'selected' : '' ?>>Dịch vụ</option>
                                </select>
                            </div>
                            <div class="col-xl-2 col-md-3 col-sm-6">
                                <label class="form-label mb-1 small fw-semibold">Nhóm VT</label>
                                <input type="text" class="form-control form-control-sm" name="nhom_vt" value="<?= htmlspecialchars($e['nhom_vt'] ?? '') ?>">
                            </div>
                            <div class="col-xl-2 col-md-3 col-sm-6">
                                <label class="form-label mb-1 small fw-semibold">TK Kho</label>
                                <input type="text" class="form-control form-control-sm" name="tk_kho" value="<?= htmlspecialchars($e['tk_kho'] ?? '1561') ?>">
                            </div>
                            <div class="col-xl-2 col-md-3 col-sm-6">
                                <label class="form-label mb-1 small fw-semibold">TK Doanh Thu</label>
                                <input type="text" class="form-control form-control-sm" name="tk_doanh_thu" value="<?= htmlspecialchars($e['tk_doanh_thu'] ?? '5111') ?>">
                            </div>
                            <div class="col-xl-2 col-md-3 col-sm-6">
                                <label class="form-label mb-1 small fw-semibold">TK Chi Phí (Giá Vốn)</label>
                                <input type="text" class="form-control form-control-sm" name="tk_chi_phi" value="<?= htmlspecialchars($e['tk_chi_phi'] ?? '632') ?>">
                            </div>
                            <div class="col-xl-2 col-md-3 col-sm-6">
                                <label class="form-label mb-1 small fw-semibold">TK Chiết Khấu</label>
                                <input type="text" class="form-control form-control-sm" name="tk_chiet_khau" value="<?= htmlspecialchars($e['tk_chiet_khau'] ?? '') ?>">
                            </div>
                            <div class="col-xl-2 col-md-3 col-sm-6">
                                <label class="form-label mb-1 small fw-semibold">Thuế suất GTGT (%)</label>
                                <input type="number" step="0.01" class="form-control form-control-sm" name="thue_suat_gtgt" value="<?= htmlspecialchars($e['thue_suat_gtgt'] ?? '10') ?>">
                            </div>
                            <div class="col-12 d-flex justify-content-end gap-2 mt-3">
                                <?php if ($editItem): ?>
                                    <a href="<?= url('danhmuc/hang') ?>" class="btn btn-sm btn-secondary px-4">Hủy</a>
                                <?php endif; ?>
                                <button type="submit" class="btn btn-sm btn-success px-4"><?= $editItem ? 'Cập Nhật' : 'Thêm Mới' ?></button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- List Table (Full width to show all columns fully) -->
        <div class="col-md-12">
            <div class="card">
                <div class="card-header bg-dark text-white fw-bold py-2"><i class="bi bi-list-ul me-1"></i> Danh Sách Hàng Hóa MISA (<?= count($list) ?> sản phẩm)</div>
                <div class="card-body table-responsive p-0">
                    <table class="table table-bordered table-striped table-hover table-sm mb-0 align-middle">
                        <thead class="table-light">
                            <tr>
                                <th class="px-3" style="width: 15%">Mã MISA</th>
                                <th class="px-3" style="width: 25%">Tên Hàng</th>
                                <th class="px-3" style="width: 15%">Tính Chất</th>
                                <th class="px-3" style="width: 9%">TK Kho</th>
                                <th class="px-3" style="width: 9%">TK Doanh Thu</th>
                                <th class="px-3" style="width: 9%">TK Giá Vốn</th>
                                <th class="px-3" style="width: 8%">Thuế GTGT</th>
                                <th class="px-3 text-center" style="width: 10%">Hành động</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($list as $item): ?>
                                <tr>
                                    <td class="px-3"><strong><?= htmlspecialchars($item['ma_misa']) ?></strong></td>
                                    <td class="px-3"><?= htmlspecialchars($item['ten_hang']) ?></td>
                                    <td class="px-3"><span class="badge bg-secondary"><?= htmlspecialchars($item['tinh_chat']) ?></span></td>
                                    <td class="px-3"><?= htmlspecialchars($item['tk_kho']) ?></td>
                                    <td class="px-3"><?= htmlspecialchars($item['tk_doanh_thu']) ?></td>
                                    <td class="px-3"><?= htmlspecialchars($item['tk_chi_phi']) ?></td>
                                    <td class="px-3"><?= htmlspecialchars($item['thue_suat_gtgt']) ?>%</td>
                                    <td class="px-3 text-center">
                                        <div class="btn-group btn-group-sm">
                                            <a href="<?= url('danhmuc/hang', ['action' => 'edit_form', 'id' => $item['id']]) ?>" class="btn btn-outline-primary" title="Sửa"><i class="bi bi-pencil"></i> Sửa</a>
                                            <a href="<?= url('danhmuc/hang', ['action' => 'delete', 'id' => $item['id']]) ?>" class="btn btn-outline-danger" onclick="return confirm('Xóa mặt hàng này?')" title="Xóa"><i class="bi bi-trash"></i> Xóa</a>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                            <?php if (empty($list)): ?>
                                <tr>
                                    <td colspan="8" class="text-center text-muted py-3">Không có dữ liệu hàng hóa</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
