<div class="container-fluid">
    <div class="row mb-4">
        <div class="col-md-12">
            <h2>Hệ thống đối chiếu & Xuất dữ liệu bán hàng MISA</h2>
            <p class="text-muted">Chuyển đổi dữ liệu hóa đơn gốc (Vsign) sang định dạng chứng từ nhập MISA nhanh chóng và chính xác.</p>
        </div>
    </div>

    <?php if ($selectedBatch): ?>
        <div class="alert alert-warning d-flex justify-content-between align-items-center mb-4">
            <span>Đang chọn lô dữ liệu: <strong><?= htmlspecialchars($selectedBatch['ten_file'] ?? 'Không rõ') ?></strong> (Kỳ: Tháng <?= htmlspecialchars(($selectedBatch['thang'] ?? '') . '/' . ($selectedBatch['nam'] ?? '')) ?>)</span>
            <a href="<?= url('dashboard', ['clear_batch' => 1]) ?>" class="btn btn-sm btn-danger">Hủy Chọn</a>
        </div>
    <?php endif; ?>

    <div class="row mb-4">
        <div class="col-md-3">
            <div class="card text-white bg-primary mb-3">
                <div class="card-body">
                    <h5 class="card-title">Mã Hàng MISA</h5>
                    <p class="card-text fs-3 mb-0"><?= number_format($cntHang) ?></p>
                    <small>Sản phẩm đã tạo danh mục</small>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-white bg-success mb-3">
                <div class="card-body">
                    <h5 class="card-title">Liên Kết Ánh Xạ</h5>
                    <p class="card-text fs-3 mb-0"><?= number_format($cntAnhXa) ?></p>
                    <small>Tên Vsign &rarr; Mã MISA</small>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-white bg-warning mb-3">
                <div class="card-body">
                    <h5 class="card-title">Khách Hàng</h5>
                    <p class="card-text fs-3 mb-0"><?= number_format($cntKhach) ?></p>
                    <small>Khách hàng đã đồng bộ</small>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-white bg-info mb-3">
                <div class="card-body">
                    <h5 class="card-title">Tổng Dòng Hóa Đơn</h5>
                    <p class="card-text fs-3 mb-0"><?= number_format($cntHoaDon) ?></p>
                    <small>Đã import vào hệ thống</small>
                </div>
            </div>
        </div>
    </div>

    <div class="row mb-4">
        <div class="col-md-6">
            <div class="card h-100">
                <div class="card-header bg-dark text-white">Trạng thái xử lý hóa đơn</div>
                <div class="card-body">
                    <ul class="list-group list-group-flush">
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            Chưa có mã MISA (Cần ánh xạ bổ sung)
                            <span class="badge bg-danger rounded-pill fs-6"><?= $statusCounts['chua_xu_ly'] ?></span>
                        </li>
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            Đã ánh xạ (Sẵn sàng xuất file MISA)
                            <span class="badge bg-success rounded-pill fs-6"><?= $statusCounts['da_anh_xa'] ?></span>
                        </li>
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            Đã xuất Excel MISA
                            <span class="badge bg-secondary rounded-pill fs-6"><?= $statusCounts['da_xuat'] ?></span>
                        </li>
                    </ul>
                    <div class="mt-4 text-center">
                        <a href="<?= url('upload/import') ?>" class="btn btn-primary me-2">Upload File Excel mới</a>
                        <a href="<?= url('hoadon/review') ?>" class="btn btn-warning">Kiểm tra & Xuất MISA</a>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card h-100">
                <div class="card-header bg-dark text-white">Quy trình 4 Bước thực hiện</div>
                <div class="card-body">
                    <ol class="list-group list-group-numbered list-group-flush">
                        <li class="list-group-item"><b>Upload File:</b> Chọn file excel chứa 3 sheets (Vsign, MaMISA, Mabanhang).</li>
                        <li class="list-group-item"><b>Bổ sung Ánh xạ:</b> Nếu có sản phẩm mới chưa ánh xạ, vào phần Ánh xạ hoặc Quản lý Hóa Đơn để sửa đổi.</li>
                        <li class="list-group-item"><b>Kiểm tra Tài khoản:</b> Hệ thống tự động tính tài khoản tiền (1111/131) theo tổng tiền hóa đơn (SUMIF &gt; 20 triệu VND).</li>
                        <li class="list-group-item"><b>Tải Excel MISA:</b> Bấm xuất file để nhận 1 file Excel Chứng từ Bán hàng gồm 49 cột chuẩn định dạng MISA.</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-header bg-secondary text-white">Lịch sử tải lên gần đây</div>
        <div class="card-body table-responsive">
            <table class="table table-bordered table-striped table-sm">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Tên File Excel</th>
                        <th>Kỳ kế toán</th>
                        <th>Số dòng dữ liệu</th>
                        <th>Trạng thái</th>
                        <th>Thời gian upload</th>
                        <th>Hành động</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($batches)): ?>
                        <tr><td colspan="7" class="text-center">Chưa có lịch sử upload nào.</td></tr>
                    <?php endif; ?>
                    <?php foreach ($batches as $batch): ?>
                        <tr>
                            <td><?= $batch['id'] ?></td>
                            <td><strong><?= htmlspecialchars($batch['ten_file']) ?></strong></td>
                            <td>Tháng <?= htmlspecialchars($batch['thang'] . '/' . $batch['nam']) ?></td>
                            <td><?= number_format($batch['so_dong_import']) ?> dòng</td>
                            <td>
                                <?php if ($batch['trang_thai'] === 'dang_xu_ly'): ?>
                                    <span class="badge bg-warning text-dark">Chờ xuất MISA</span>
                                <?php elseif ($batch['trang_thai'] === 'thanh_cong'): ?>
                                    <span class="badge bg-success">Đã xuất Excel</span>
                                <?php else: ?>
                                    <span class="badge bg-danger">Lỗi</span>
                                <?php endif; ?>
                            </td>
                            <td><?= htmlspecialchars($batch['created_at']) ?></td>
                            <td>
                                <a href="<?= url('dashboard', ['select_batch' => $batch['id']]) ?>" class="btn btn-sm btn-outline-primary">Chọn</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
