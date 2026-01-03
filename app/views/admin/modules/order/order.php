<body>
    <!-- Main content -->
    <section class="content">
        <div class="container-fluid">

            <?= (!empty($msg)) ? $msg : ''; ?>
            <form action="" method="get">
                <div class="row">
                    <div class="col-9">
                        <input type="search" class="form-control" value="" name="key" id=""
                            placeholder="Nhập id đơn hàng cần tìm...">
                    </div>
                    <div class="col-3">
                        <button type="submit" class="btn btn-primary btn-block ">Tìm kiếm</button>
                    </div>
                </div>
            </form>
            <hr>
            <div class="table-responsive mb-4">
                <table class="table table-bordered align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>Mã đơn</th>
                            <th>Khách hàng</th>
                            <th>Ngày đặt</th>
                            <th>Tổng tiền</th>
                            <th>Trạng thái hiện tại</th>
                            <th>Cập nhật trạng thái</th>
                            <th>Thao tác</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        if (!empty($dataOr)):
                        foreach ($dataOr as $value): ?>
                            <tr>
                                <td><?= $value['IdOrder'] ?></td>
                                <td><?= $value['HoTen'] ?></td>
                                <td><?= $value['NgayDat'] ?></td>
                                <td><?= number_format($value['TongTien'], 0, ',', '.') . '₫' ?></td>

                                <?php if ($value['TrangThai'] == 0): ?>
                                    <td><span class="badge bg-warning text-dark">Chờ xác nhận</span></td>

                                <?php elseif ($value['TrangThai'] == 1): ?>
                                    <td><span class="badge bg-warning text-dark">Đang chuẩn bị hàng</span></td>

                                <?php elseif ($value['TrangThai'] == 2): ?>
                                    <td><span class="badge bg-warning text-dark">Đang giao hàng</span></td>

                                <?php elseif ($value['TrangThai'] == 3): ?>
                                    <td><span class="badge bg-success text-dark">Hoàn tất</span></td>

                                <?php elseif ($value['TrangThai'] == 4): ?>
                                    <td><span class="badge bg-danger text-dark">Đã hủy</span></td>

                                <?php endif; ?>

                                <td>
                                    <form method="post" action="<?= _WEB_ROOT_ADMIN ?>/cap-nhat-don-hang-<?= $value['MaDonHang']; ?>.html">
                                        <div class="input-group">
                                            <select class="form-select form-select-sm" name="status">
                                                <option value="0" <?= ($value['TrangThai']==0)?'selected':false; ?>>Chờ xác nhận</option>
                                                <option value="1" <?= ($value['TrangThai']==1)?'selected':false; ?>>Đang chuẩn bị hàng</option>
                                                <option value="2" <?= ($value['TrangThai']==2)?'selected':false; ?>>Đang giao</option>
                                                <option value="3" <?= ($value['TrangThai']==3)?'selected':false; ?>>Hoàn tất</option>
                                                <option value="4" <?= ($value['TrangThai']==4)?'selected':false; ?>>Đã hủy</option>
                                            </select>
                                            <button class="btn btn-success btn-sm" type="submit"
                                                title="Cập nhật trạng thái"><i class="fa fa-check"></i></button>
                                        </div>
                                    </form>
                                </td>
                                <td>
                                    <a href="<?= _WEB_ROOT_ADMIN ?>/chi-tiet-don-hang-<?= $value['MaDonHang'] ?>.html"
                                        class="btn btn-info btn-sm">Xem chi tiết</a>
                                </td>
                            </tr>
                        <?php
            endforeach;
          else:
            ?>
            <tr>
              <td colspan="7">
                <div class="alert alert-secondary text-center" role="alert">
                  Không có đơn hàng
                </div>
              </td>
            </tr>
          <?php
          endif
          ?>
                    </tbody>
                </table>
                <?php echo $pagination->createLinks(); ?>
            </div>
    </section>
</body>