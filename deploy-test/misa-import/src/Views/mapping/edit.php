<?php $m = $mapping ?? []; ?>
<div class="container-fluid">
    <div class="row mb-3">
        <div class="col-md-6 offset-md-3">
            <div class="card">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0"><?= $mapping ? 'Sửa Ánh Xạ' : 'Thêm Ánh Xạ Mới' ?></h5>
                </div>
                <div class="card-body">
                    <?php if ($error): ?>
                        <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
                    <?php endif; ?>

                    <form method="POST" action="<?= url('mapping/edit', $id > 0 ? ['id' => $id] : []) ?>">
                        <div class="mb-3">
                            <label class="form-label">Tên Hàng Vsign (tên từ Hóa Đơn gốc) *</label>
                            <input type="text" class="form-control" name="ten_hang_vsign" value="<?= htmlspecialchars($m['ten_hang_vsign'] ?? $prefillTenHang) ?>" required placeholder="Ví dụ: Nước ngọt Coca Cola">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Đơn Vị Tính (ĐVT)</label>
                            <input type="text" class="form-control" name="dvt" value="<?= htmlspecialchars($m['dvt'] ?? $prefillDvt) ?>" placeholder="Ví dụ: Lon">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Mã MISA ánh xạ sang *</label>
                            <input type="text" class="form-control" name="ma_misa" list="misa_list" value="<?= htmlspecialchars($m['ma_misa'] ?? '') ?>" placeholder="Gõ hoặc nhấp đúp để tìm kiếm mã/tên..." required autocomplete="off">
                            <datalist id="misa_list">
                                <?php foreach ($hangList as $hang): ?>
                                    <option value="<?= htmlspecialchars($hang['ma_misa']) ?>">
                                        <?= htmlspecialchars($hang['ma_misa'] . ' - ' . $hang['ten_hang']) ?>
                                    </option>
                                <?php endforeach; ?>
                            </datalist>
                            <div class="form-text">Mẹo: Nhấp đúp vào ô trống để xem toàn bộ danh mục MISA. Nếu chưa có mã, <a href="<?= url('danhmuc/hang') ?>" target="_blank">Thêm Hàng Hóa MISA mới</a>.</div>
                        </div>
                        <div class="d-flex justify-content-between">
                            <a href="<?= url('mapping/list') ?>" class="btn btn-secondary">Quay lại danh sách</a>
                            <button type="submit" class="btn btn-success"><?= $mapping ? 'Cập Nhật' : 'Lưu Lại' ?></button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
