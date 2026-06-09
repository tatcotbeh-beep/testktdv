<div class="container-fluid">
    <div class="row mb-3">
        <div class="col-md-12 d-flex justify-content-between align-items-center">
            <h2>Kiểm Tra & Chuẩn Bị Xuất MISA</h2>
            <div>
                <a href="<?= url('hoadon/list') ?>" class="btn btn-secondary">Quay lại Hóa Đơn</a>
            </div>
        </div>
    </div>

    <?php if (!empty($populateError)): ?>
        <div class="alert alert-danger">Lỗi khi tạo dữ liệu chứng từ: <?= htmlspecialchars($populateError) ?></div>
    <?php endif; ?>

    <?php if ($batchId === 0): ?>
        <div class="alert alert-warning">
            <h5>Chưa chọn lô dữ liệu. Vui lòng quay lại Dashboard để Chọn lô cần xuất.</h5>
        </div>
    <?php elseif (!empty($ready)): ?>
        <div class="alert alert-success">
            <h5>Dữ liệu chứng từ đã sẵn sàng để xuất MISA.</h5>
        </div>
    <?php else: ?>
        <div class="alert alert-info">
            <h5>Lô dữ liệu này chưa có hóa đơn nào đủ điều kiện xuất (cần ánh xạ mã MISA).</h5>
        </div>
    <?php endif; ?>

    <div class="card mb-4">
        <div class="card-header bg-dark text-white">Tổng quan Chứng từ Sẽ Xuất</div>
        <div class="card-body">
            <div class="row text-center mb-3">
                <div class="col-md-4">
                    <h3><?= count($invoiceTotalsDisplay) ?></h3>
                    <p class="text-muted">Tổng số hóa đơn</p>
                </div>
                <div class="col-md-4">
                    <h3><?= count($ready) ?></h3>
                    <p class="text-muted">Số dòng chi tiết sản phẩm</p>
                </div>
                <div class="col-md-4">
                    <h3><?= number_format(array_sum($invoiceTotalsDisplay)) ?> đ</h3>
                    <p class="text-muted">Tổng doanh số thanh toán (gồm thuế)</p>
                </div>
            </div>
            <div class="d-flex justify-content-center">
                <form action="<?= url('export/generate') ?>" method="POST">
                    <button type="submit" class="btn btn-lg btn-success" <?= empty($ready) ? 'disabled' : '' ?>>
                        Tải File Excel xuất MISA (49 cột chuẩn) (.xlsx)
                    </button>
                </form>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-header bg-secondary text-white">Xem trước Chi tiết Chứng từ & Tài khoản Hạch toán</div>
        <div class="card-body table-responsive">
            <table class="table table-bordered table-striped table-sm" style="font-size:0.8rem;white-space:nowrap;">
                <thead class="table-dark">
                    <tr>
                        <th>#</th><th>Hiển thị trên sổ</th><th>Hình thức bán hàng</th><th>PTTT</th><th>Kiêm PXK</th>
                        <th>XK phi thuế quan</th><th>Lập kèm HĐ</th><th>Đã lập HĐ</th><th>Ngày hạch toán</th><th>Ngày chứng từ</th>
                        <th>Số chứng từ</th><th>Số phiếu xuất</th><th>Lý do xuất</th><th>Số hóa đơn</th><th>Ngày hóa đơn</th>
                        <th>Mã KH</th><th>Tên KH</th><th>Địa chỉ</th><th>MST</th><th>Diễn giải</th><th>Nộp vào TK</th>
                        <th>NV bán hàng</th><th>Mã hàng</th><th>Tên hàng</th><th>Hàng KM</th><th>TK Nợ</th><th>TK DT Có</th>
                        <th>ĐVT</th><th>Số lượng</th><th>Đơn giá sau thuế</th><th>Đơn giá</th><th>Thành tiền</th>
                        <th>Tỷ lệ CK (%)</th><th>Tiền CK</th><th>TK CK</th><th>Giá tính thuế XK</th><th>% thuế XK</th>
                        <th>Tiền thuế XK</th><th>TK thuế XK</th><th>% thuế GTGT</th><th>Tỷ lệ thuế khác</th><th>Tiền thuế GTGT</th>
                        <th>TK thuế GTGT</th><th>HH không TH tờ khai</th><th>Kho</th><th>TK giá vốn</th><th>TK kho</th>
                        <th>Đơn giá vốn</th><th>Tiền vốn</th><th>Hàng giữ hộ/bán hộ</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($ready)): ?>
                        <tr><td colspan="50" class="text-center">Chưa có dữ liệu chứng từ nào sẵn sàng.</td></tr>
                    <?php endif; ?>
                    <?php foreach ($ready as $item): ?>
                        <?php
                        $soHdKey = (string) (float) $item['so_hoa_don'];
                        $totalInvoiceAmt = $invoiceTotalsDisplay[$soHdKey] ?? 0;
                        $tkNoDisplay = $item['tk_tien_chi_phi_no'] ?: (($totalInvoiceAmt >= 20000000) ? '131' : '1111');
                        ?>
                        <tr>
                            <td><?= $item['id'] ?></td>
                            <td class="text-center"><?= $item['hien_thi_tren_so'] ? '✓' : '✗' ?></td>
                            <td><?= htmlspecialchars($item['hinh_thuc_ban_hang']) ?></td>
                            <td><?= htmlspecialchars($item['phuong_thuc_thanh_toan']) ?></td>
                            <td class="text-center"><?= $item['kiem_phieu_xuat_kho'] ? '✓' : '✗' ?></td>
                            <td class="text-center"><?= $item['xk_vao_khu_phi_thue_quan'] ? '✓' : '✗' ?></td>
                            <td class="text-center"><?= $item['lap_kem_hoa_don'] ? '✓' : '✗' ?></td>
                            <td class="text-center"><?= $item['da_lap_hoa_don'] ? '✓' : '✗' ?></td>
                            <td><?= htmlspecialchars($item['ngay_hach_toan']) ?></td>
                            <td><?= htmlspecialchars($item['ngay_chung_tu']) ?></td>
                            <td><strong><?= htmlspecialchars($item['so_chung_tu']) ?></strong></td>
                            <td><?= htmlspecialchars($item['so_phieu_xuat']) ?></td>
                            <td><?= htmlspecialchars($item['ly_do_xuat']) ?></td>
                            <td><?= htmlspecialchars((string) (float) $item['so_hoa_don']) ?></td>
                            <td><?= htmlspecialchars($item['ngay_hoa_don']) ?></td>
                            <td><?= htmlspecialchars($item['ma_khach_hang']) ?></td>
                            <td><?= htmlspecialchars($item['ten_khach_hang']) ?></td>
                            <td><?= htmlspecialchars($item['dia_chi']) ?></td>
                            <td><?= htmlspecialchars($item['ma_so_thue']) ?></td>
                            <td><?= htmlspecialchars($item['dien_giai']) ?></td>
                            <td><?= htmlspecialchars($item['nop_vao_tk']) ?></td>
                            <td><?= htmlspecialchars($item['nv_ban_hang']) ?></td>
                            <td><span class="badge bg-info text-dark"><?= htmlspecialchars($item['ma_hang']) ?></span></td>
                            <td><?= htmlspecialchars($item['ten_hang']) ?></td>
                            <td class="text-center"><?= $item['hang_khuyen_mai'] ? '✓' : '✗' ?></td>
                            <td><span class="badge bg-warning text-dark"><?= $tkNoDisplay ?></span></td>
                            <td><span class="badge bg-success"><?= htmlspecialchars($item['tk_doanh_thu_co']) ?></span></td>
                            <td><?= htmlspecialchars($item['dvt']) ?></td>
                            <td class="text-end"><?= number_format($item['so_luong'], 2) ?></td>
                            <td class="text-end"><?= number_format($item['don_gia_sau_thue'], 2) ?></td>
                            <td class="text-end"><?= number_format($item['don_gia']) ?></td>
                            <td class="text-end"><?= number_format($item['thanh_tien']) ?></td>
                            <td class="text-end"><?= number_format($item['ty_le_ck'], 2) ?></td>
                            <td class="text-end"><?= number_format($item['tien_chiet_khau']) ?></td>
                            <td><?= htmlspecialchars($item['tk_chiet_khau']) ?></td>
                            <td class="text-end"><?= number_format($item['gia_tinh_thue_xk']) ?></td>
                            <td class="text-end"><?= number_format($item['pct_thue_xk'], 2) ?></td>
                            <td class="text-end"><?= number_format($item['tien_thue_xk']) ?></td>
                            <td><?= htmlspecialchars($item['tk_thue_xk']) ?></td>
                            <td class="text-end"><?= number_format($item['pct_thue_gtgt'], 2) ?></td>
                            <td class="text-end"><?= number_format($item['ty_le_tinh_thue_khac'], 2) ?></td>
                            <td class="text-end"><?= number_format($item['tien_thue_gtgt']) ?></td>
                            <td><?= htmlspecialchars($item['tk_thue_gtgt']) ?></td>
                            <td class="text-center"><?= $item['hh_khong_th_tren_to_khai_gtgt'] ? '✓' : '✗' ?></td>
                            <td><?= htmlspecialchars($item['kho']) ?></td>
                            <td><span class="badge bg-light text-dark"><?= htmlspecialchars($item['tk_gia_von']) ?></span></td>
                            <td><span class="badge bg-light text-dark"><?= htmlspecialchars($item['tk_kho']) ?></span></td>
                            <td class="text-end"><?= number_format($item['don_gia_von'], 2) ?></td>
                            <td class="text-end"><?= number_format($item['tien_von']) ?></td>
                            <td class="text-center"><?= $item['hang_hoa_giu_ho_ban_ho'] ? '✓' : '✗' ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
