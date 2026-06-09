<div class="container-fluid">
    <div class="row">
        <div class="col-md-8 offset-md-2">
            <div class="card mt-4">
                <div class="card-header bg-primary text-white">
                    <h4>Upload File Excel Hóa Đơn Vsign</h4>
                </div>
                <div class="card-body">
                    <?php if ($success): ?>
                        <div class="alert alert-success">
                            <?= htmlspecialchars($success) ?>
                            <br>
                            <a href="<?= url('hoadon/list') ?>" class="btn btn-sm btn-success mt-2">Xem Hóa Đơn Vừa Import</a>
                        </div>
                    <?php endif; ?>
                    <?php if ($error): ?>
                        <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
                    <?php endif; ?>

                    <form method="POST" action="<?= url('upload/import') ?>" enctype="multipart/form-data">
                        <div class="mb-3">
                            <label class="form-label">Chọn File Excel (*.xlsx, *.xls)</label>
                            <input class="form-control" type="file" name="excel_file" accept=".xlsx, .xls" required>
                            <div class="form-text">
                                File Excel nên chứa các sheet:
                                <ul>
                                    <li><b>Vsign</b>: Chứa dữ liệu hóa đơn gốc</li>
                                    <li><b>Mabanhang</b>: (Tùy chọn) Bảng ánh xạ tự động</li>
                                    <li><b>MaMISA</b>: (Tùy chọn) Danh mục hàng hóa MISA</li>
                                </ul>
                            </div>
                        </div>
                        <button type="submit" class="btn btn-primary w-100">Upload & Xử Lý</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
