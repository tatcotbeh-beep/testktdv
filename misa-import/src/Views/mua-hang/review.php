<div class="container-fluid">
    <div class="page-title mb-4">
        <div>
            <h2 class="mb-1">Kiểm tra & xuất mua hàng</h2>
            <p class="text-muted mb-0">Xem trước dữ liệu mua hàng và xuất Excel MISA.</p>
        </div>
        <a href="<?= url('mua-hang/list') ?>" class="btn btn-outline-secondary">Danh sách lô</a>
    </div>

    <?php if ($batchInfo): ?>
    <div class="alert alert-info d-flex justify-content-between align-items-center mb-4">
        <div>
            <strong>Lô dữ liệu:</strong> <?= htmlspecialchars($batchInfo['ten_file'] ?? '') ?> (Tháng <?= htmlspecialchars($batchInfo['thang'] ?? '') ?>/<?= htmlspecialchars($batchInfo['nam'] ?? '') ?>)
        </div>
        <div>
            <a href="<?= url('mua-hang/auto-map', ['batch_id' => $batch_id]) ?>" class="btn btn-sm btn-outline-warning">Tự động ánh xạ</a>
            <a href="<?= url('dashboard', ['clear_batch' => 1]) ?>" class="btn btn-sm btn-outline-danger ms-1">Hủy chọn lô</a>
        </div>
    </div>
    <?php else: ?>
    <div class="alert alert-warning">
        Không có lô dữ liệu được chọn. Quay lại <a href="<?= url('mua-hang/list') ?>">danh sách lô</a>.
    </div>
    <?php return; endif; ?>

    <div class="row g-4">
        <div class="col-lg-6">
            <div class="card shadow-sm border-primary">
                <div class="card-header bg-primary text-white">
                    <strong>Mua hàng qua kho (tồn kho)</strong>
                    <span class="badge bg-light text-primary float-end"><?= count($rows_qua_kho) ?> dòng</span>
                </div>
                <div class="card-body">
                    <?php if (!empty($rows_qua_kho)): ?>
                        <div class="table-responsive">
                            <table class="table table-sm table-striped">
                                <thead class="table-dark">
                                    <tr>
                                        <th>Số HĐ</th>
                                        <th>Mã hàng</th>
                                        <th>Tên hàng</th>
                                        <th class="text-end">Thành tiền</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($rows_qua_kho as $row): ?>
                                        <tr>
                                            <td><?= htmlspecialchars($row['so_hoa_don'] ?? '') ?></td>
                                            <td><code><?= htmlspecialchars($row['ma_hang'] ?? '') ?></code></td>
                                            <td><?= htmlspecialchars(substr($row['ten_hang'] ?? '', 0, 40)) ?></td>
                                            <td class="text-end"><?= number_format((float)($row['thanh_tien'] ?? 0)) ?></td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                        <div class="mt-3">
                            <strong>Tổng giá trị:</strong> <?= number_format(array_sum(array_column($rows_qua_kho, 'thanh_tien'))) ?>
                        </div>
                    <?php else: ?>
                        <div class="alert alert-secondary text-center py-3">
                            Không có dữ liệu mua hàng qua kho.
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <div class="col-lg-6">
            <div class="card shadow-sm border-info">
                <div class="card-header bg-info text-white">
                    <strong>Mua hàng không qua kho (dịch vụ)</strong>
                    <span class="badge bg-light text-info float-end"><?= count($rows_khong_qua_kho) ?> dòng</span>
                </div>
                <div class="card-body">
                    <?php if (!empty($rows_khong_qua_kho)): ?>
                        <div class="table-responsive">
                            <table class="table table-sm table-striped">
                                <thead class="table-dark">
                                    <tr>
                                        <th>Số HĐ</th>
                                        <th>Mã hàng</th>
                                        <th>Tên hàng</th>
                                        <th class="text-end">Thành tiền</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($rows_khong_qua_kho as $row): ?>
                                        <tr>
                                            <td><?= htmlspecialchars($row['so_hoa_don'] ?? '') ?></td>
                                            <td><code><?= htmlspecialchars($row['ma_hang'] ?? '') ?></code></td>
                                            <td><?= htmlspecialchars(substr($row['ten_hang'] ?? '', 0, 40)) ?></td>
                                            <td class="text-end"><?= number_format((float)($row['thanh_tien'] ?? 0)) ?></td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                        <div class="mt-3">
                            <strong>Tổng giá trị:</strong> <?= number_format(array_sum(array_column($rows_khong_qua_kho, 'thanh_tien'))) ?>
                        </div>
                    <?php else: ?>
                        <div class="alert alert-secondary text-center py-3">
                            Không có dữ liệu mua hàng không qua kho.
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    <div class="row mt-4">
        <div class="col-12">
            <div class="card shadow-sm">
                <div class="card-header bg-success text-white">
                    <strong>Tổng hợp & Xuất Excel MISA</strong>
                </div>
                <div class="card-body text-center">
                    <?php $totalRows = count($rows_qua_kho) + count($rows_khong_qua_kho); ?>
                    <h4 class="mb-3">
                        <span class="badge bg-primary">Qua kho: <?= count($rows_qua_kho) ?></span>
                        <span class="badge bg-info ms-2">Không qua kho: <?= count($rows_khong_qua_kho) ?></span>
                    </h4>
                    <p class="lead">Tổng cộng <strong><?= number_format($totalRows) ?></strong> dòng dữ liệu sẵn sàng xuất.</p>
                    <div class="mt-4">
                        <a href="<?= url('mua-hang/export', ['batch_id' => $batch_id]) ?>" class="btn btn-lg btn-success <?= $totalRows === 0 ? 'disabled' : '' ?>">
                            <i class="bi bi-file-earmark-excel"></i> Xuất Excel MISA
                        </a>
                        <a href="<?= url('mua-hang/list') ?>" class="btn btn-lg btn-outline-secondary ms-2">Quay lại danh sách</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>