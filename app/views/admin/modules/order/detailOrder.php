<div class="container py-5">
    <?php foreach($infoUser as $value): ?>
    <h2 class="mb-4 text-center">Chi tiết đơn hàng #<?= $value['IdOrder']  ?></h2>
    <div class="card mx-auto p-4 mb-4" style="max-width: 700px;">
        <div class="row mb-3">
            <div class="col-6 fw-bold">Khách hàng:</div>
            <div class="col-6"><?= $value['HoTen']  ?></div>
        </div>
        <div class="row mb-3">
            <div class="col-6 fw-bold">Ngày đặt:</div>
            <div class="col-6"><?= $value['NgayDat']  ?></div>
        </div>
        <div class="row mb-3">
            <div class="col-6 fw-bold">Tổng tiền:</div>
            <div class="col-6"><?= number_format($value['TongTien'],0,'.',',').' ₫' ?></div>
        </div>
        <div class="row mb-3">
            <div class="col-6 fw-bold">Trạng thái:</div>
            <!-- <span class="badge bg-warning text-dark">Chờ xác nhận</span> -->
            <div class="col-6">
            <?php if ($value['TrangThai']==0): ?>
                    <span class="badge bg-warning text-dark ">Chờ xác nhận</span>
                    <?php elseif ($value['TrangThai']==1): ?>
                    <span class="badge bg-warning text-dark">Đang chuẩn bị hàng</span>
                    <?php elseif ($value['TrangThai']==2): ?>
                    <span class="badge bg-warning text-dark">Đang giao hàng</span>
                    <?php elseif ($value['TrangThai']==3): ?>
                    <span class="badge bg-success text-dark">Hoàn tất</span>
                    <?php elseif ($value['TrangThai']==4): ?>
                    <span class="badge bg-danger text-dark">Đã hủy</span>
                    <?php endif; ?>
            </div>
        </div>
        <hr>
        <h5 class="mb-3">Sản phẩm</h5>
        <ul class="list-group mb-4">
            <?php foreach ($orderDetail as $item): ?>
            <li class="list-group-item d-flex align-items-center">
                <img src="<?= _WEB_ROOT ?>/app/views/templates/client/img/<?= $item['URL'] ?>" alt="iPad Mini" width="60" class="me-3 rounded">
                <div>
                    <div><?= $item['TenSanPham'] ?></div>
                    <small><?= $item['SoLuong'] ?> x <?= number_format($item['Gia'],0,'.',','). ' ₫' ?></small>
                </div>
            </li>
            <?php endforeach;  ?>
        </ul>
        <hr>
        <div class="row mb-3">
            <div class="col-6 fw-bold">Địa chỉ giao hàng:</div>
            <div class="col-6"><?= $value['DiaChi'] ?></div>
        </div>
        <div class="row mb-3">
            <div class="col-6 fw-bold">Ghi chú:</div>
            <div class="col-6"><?= $value['GhiChu'] ?></div>
        </div>
        <div class="text-center mt-4">
            <a href="<?= _WEB_ROOT_ADMIN ?>/don-hang.html" class="btn btn-outline-primary px-4 py-2">Quay lại danh sách đơn hàng</a>
        </div>
    </div>
    <?php endforeach; ?>
</div>
