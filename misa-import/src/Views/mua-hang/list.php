<div class="container-fluid">
    <div class="page-title mb-4">
        <div>
            <h2 class="mb-1">Lịch sử mua hàng</h2>
            <p class="text-muted mb-0">Danh sách các lô dữ liệu mua hàng đã import.</p>
        </div>
        <a href="<?= url('upload/import-mua-hang') ?>" class="btn btn-primary">Import mới</a>
    </div>

    <?php if (!empty($batches)): ?>
    <div class="card shadow-sm">
        <div class="card-header bg-dark text-white">
            <strong>Danh sách lô mua hàng</strong>
        </div>
        <div class="card-body table-responsive">
            <table class="table table-hover table-striped table-bordered">
                <thead class="table-dark">
                    <tr>
                        <th width="50">ID</th>
                        <th>Tên file</th>
                        <th>Kỳ kế toán</th>
                        <th class="text-center">Số HĐ</th>
                        <th class="text-center">Đã ánh xạ</th>
                        <th>Trạng thái</th>
                        <th>Upload lúc</th>
                        <th width="140">Hành động</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($batches as $batch): ?>
                        <tr>
                            <td><?= $batch['id'] ?></td>
                            <td><strong><?= htmlspecialchars($batch['ten_file']) ?></strong></td>
                            <td>Tháng <?= htmlspecialchars($batch['thang']) ?>/<?= htmlspecialchars($batch['nam']) ?></td>
                            <td class="text-center"><?= number_format((int)($batch['total_invoices'] ?? 0)) ?></td>
                            <td class="text-center">
                                <span class="badge bg-<?= ($batch['mapped_count'] ?? 0) > 0 ? 'success' : 'secondary' ?>">
                                    <?= number_format((int)($batch['mapped_count'] ?? 0)) ?>
                                </span>
                            </td>
                            <td>
                                <?php if ($batch['trang_thai'] === 'dang_xu_ly'): ?>
                                    <span class="badge bg-warning text-dark">Chờ xử lý</span>
                                <?php elseif ($batch['trang_thai'] === 'thanh_cong'): ?>
                                    <span class="badge bg-success">Đã xuất</span>
                                <?php else: ?>
                                    <span class="badge bg-danger">Lỗi</span>
                                <?php endif; ?>
                            </td>
                            <td><?= htmlspecialchars($batch['created_at']) ?></td>
                            <td class="text-nowrap">
                                <?php if ($batch['trang_thai'] !== 'loi'): ?>
                                    <a href="<?= url('mua-hang/review', ['batch_id' => $batch['id']]) ?>" class="btn btn-sm btn-primary">Xem</a>
                                    <a href="<?= url('mua-hang/export', ['batch_id' => $batch['id']]) ?>" class="btn btn-sm btn-success <?= ($batch['mapped_count'] ?? 0) === 0 ? 'disabled' : '' ?>">Xuất</a>
                                <?php else: ?>
                                    <span class="text-muted">Lỗi</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
    <?php else: ?>
    <div class="alert alert-warning text-center py-4">
        <h4 class="mb-3">Chưa có lô mua hàng nào.</h4>
        <p>Hãy bắt đầu bằng cách import file Excel mua hàng.</p>
        <a href="<?= url('upload/import-mua-hang') ?>" class="btn btn-lg btn-primary mt-2">Import mua hàng</a>
    </div>
    <?php endif; ?>
</div>