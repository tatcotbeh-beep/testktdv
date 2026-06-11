<div class="container-fluid">
    <div class="row mb-3">
        <div class="col-md-12 d-flex justify-content-between align-items-center">
            <h2>Quản lý Hóa Đơn Vsign</h2>
            <div>
                <a href="<?= url('hoadon/review') ?>" class="btn btn-warning">Kiểm tra & Xuất File MISA</a>
            </div>
        </div>
    </div>

    <?php if ($batchInfo): ?>
        <div class="alert alert-info d-flex justify-content-between align-items-center mb-3">
            <span>Đang xem hóa đơn từ file: <strong><?= htmlspecialchars($batchInfo['ten_file']) ?></strong> (Kỳ: Tháng <?= htmlspecialchars($batchInfo['thang'] . '/' . $batchInfo['nam']) ?>)</span>
            <a href="<?= url('dashboard', ['clear_batch' => 1]) ?>" class="btn btn-sm btn-danger">Hủy Chọn Lô</a>
        </div>
    <?php else: ?>
        <div class="alert alert-warning mb-3">
            <span>Vui lòng truy cập <a href="<?= url('dashboard') ?>">Dashboard</a> và chọn một lô dữ liệu để xem hóa đơn.</span>
        </div>
    <?php endif; ?>

    <div class="row mb-3">
        <div class="col-md-12">
            <form class="d-flex" method="GET" action="<?= \MisaImport\Core\Application::basePath() ?>/index.php">
                <input type="hidden" name="route" value="hoadon/list">
                <?php if ($batchId > 0): ?>
                    <input type="hidden" name="import_batch_id" value="<?= htmlspecialchars((string) $batchId) ?>">
                <?php endif; ?>
                <input class="form-control me-2" type="search" name="search" placeholder="Số HĐ, Tên Hàng, Mã KH..." value="<?= htmlspecialchars($search) ?>">
                <select class="form-select me-2" name="status">
                    <option value="">-- Tất cả trạng thái --</option>
                    <option value="chua_xu_ly" <?= $status === 'chua_xu_ly' ? 'selected' : '' ?>>Chưa có mã MISA (<?= $counts['chua_xu_ly'] ?>)</option>
                    <option value="da_anh_xa" <?= $status === 'da_anh_xa' ? 'selected' : '' ?>>Đã có mã MISA (<?= $counts['da_anh_xa'] ?>)</option>
                    <option value="da_xuat" <?= $status === 'da_xuat' ? 'selected' : '' ?>>Đã xuất Excel (<?= $counts['da_xuat'] ?>)</option>
                </select>
                <button class="btn btn-outline-success" type="submit">Lọc</button>
            </form>
        </div>
    </div>

    <div class="card">
        <div class="card-header bg-dark text-white">Danh sách Hóa Đơn (Giới hạn hiển thị 500 dòng)</div>
        <div class="card-body table-responsive">
            <table class="table table-bordered table-striped table-sm">
                <thead>
                    <tr>
                        <th>Số HĐ</th>
                        <th>Ngày HĐ</th>
                        <th>Khách Hàng</th>
                        <th>Tên Hàng Vsign</th>
                        <th>ĐVT</th>
                        <th>Số Lượng</th>
                        <th>Thành Tiền</th>
                        <th>Trạng Thái</th>
                        <th>Hành động</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($list)): ?>
                        <tr><td colspan="9" class="text-center">Không tìm thấy dữ liệu.</td></tr>
                    <?php endif; ?>
                    <?php foreach ($list as $item): ?>
                        <tr>
                            <td><?= htmlspecialchars($item['so_hd']) ?></td>
                            <td><?= htmlspecialchars($item['ngay_hd']) ?></td>
                            <td><?= htmlspecialchars($item['ma_kh']) ?></td>
                            <td><?= htmlspecialchars($item['ten_hang']) ?></td>
                            <td><?= htmlspecialchars($item['dvt']) ?></td>
                            <td class="text-end"><?= number_format($item['so_luong'], 2) ?></td>
                            <td class="text-end"><?= number_format($item['thanh_tien']) ?></td>
                            <td>
                                <?php if ($item['trang_thai'] === 'chua_xu_ly'): ?>
                                    <span class="badge bg-danger">Thiếu mã MISA</span>
                                <?php elseif ($item['trang_thai'] === 'da_anh_xa'): ?>
                                    <span class="badge bg-success">Đã ánh xạ</span>
                                <?php else: ?>
                                    <span class="badge bg-secondary">Đã xuất</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <?php if ($item['trang_thai'] === 'chua_xu_ly'): ?>
                                    <a href="<?= url('mapping/edit', ['ten_hang_vsign' => $item['ten_hang'], 'dvt' => $item['dvt']]) ?>" class="btn btn-sm btn-primary" target="_blank">Thêm Ánh Xạ</a>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
