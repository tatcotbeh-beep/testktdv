<div class="container-fluid">
    <div class="page-title mb-4">
        <div>
            <h2 class="mb-1">Import hóa đơn mua hàng</h2>
            <p class="text-muted mb-0">Nạp file mua hàng, tách dữ liệu qua kho / không qua kho, chuẩn bị xuất MISA.</p>
        </div>
        <a href="<?= url('mua-hang/list') ?>" class="btn btn-outline-secondary">Lịch sử mua hàng</a>
    </div>

    <?php if ($success): ?>
        <div class="alert alert-success d-flex justify-content-between align-items-center">
            <span><?= htmlspecialchars($success) ?></span>
            <a href="<?= url('mua-hang/list') ?>" class="btn btn-sm btn-success">Xem lô vừa import</a>
        </div>
    <?php endif; ?>

    <?php if ($error): ?>
        <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <div class="row g-4">
        <div class="col-lg-7">
            <div class="card shadow-sm">
                <div class="card-header bg-primary text-white">
                    <strong>Chọn file Excel mua hàng</strong>
                </div>
                <div class="card-body">
                    <form method="POST" action="<?= url('upload/import-mua-hang') ?>" enctype="multipart/form-data">
                        <div class="mb-3">
                            <label class="form-label">File Excel (*.xlsx, *.xls)</label>
                            <input class="form-control form-control-lg" type="file" name="excel_file" accept=".xlsx,.xls" required>
                        </div>
                        <button type="submit" class="btn btn-primary btn-lg w-100">Upload & xử lý mua hàng</button>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-lg-5">
            <div class="card border-info shadow-sm h-100">
                <div class="card-header bg-info text-white">
                    <strong>Luồng xử lý</strong>
                </div>
                <div class="card-body">
                    <ol class="mb-0 ps-3">
                        <li>Upload file mua hàng.</li>
                        <li>Hệ thống lưu lô dữ liệu loại <strong>mua_hang</strong>.</li>
                        <li>Tự động ánh xạ tên hàng với mã MISA.</li>
                        <li>Kiểm tra chứng từ qua kho / không qua kho.</li>
                        <li>Xuất Excel MISA mua hàng.</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>
</div>