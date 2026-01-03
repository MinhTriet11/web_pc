<body>
    <!-- Main content -->
    <section class="content">
        <div class="container-fluid">

            <?= (!empty($msg)) ? $msg : ''; ?>
            <form action="" method="get">
                <div class="row">
                    <div class="col-9">
                        <input type="search" class="form-control" value="" name="key" id=""
                            placeholder="Khách hàng cần tìm...">
                    </div>
                    <div class="col-3">
                        <button type="submit" class="btn btn-primary btn-block ">Tìm kiếm</button>
                    </div>
                </div>
            </form>
            <hr>
            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th width="5%">STT</th>
                        <th>Họ tên</th>
                        <th>Email</th>
                        <th>Số điện thoại</th>
                        <th>Trạng thái</th>
                        <th width="15%">Địa chỉ</th>
                        <th width="15%">Thời gian</th>
                        <th width="10%">Hạng thành viên</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    if (!empty($cus_list)):
                        $id = 1;
                        foreach ($cus_list as $cus):
                    ?>
                            <tr>
                                <td><?= $id++ ?></td>
                                <td>
                                    <?= $cus['HoTen'] ?>
                                </td>
                                <td>
                                    <a href="mailto:<?= $cus['Email'] ?>"><?= $cus['Email'] ?></a>
                                </td>
                                <td width="10%"><?= $cus['SoDienThoai'] ?></td>
                                <td>
                                    <?php
                                    if (isset($cus['TrangThai'])) {
                                        if ($cus['TrangThai'] == 1) {
                                            echo '<button class="btn btn-success btn-sm">Hoạt động</button> <br/>';
                                        } else {
                                            echo '<button class="btn btn-danger btn-sm">Đã khóa</button><br/>';
                                        }
                                    }

                                    if ($cus['TrangThai'] == 1) {
                                        echo '<a href="' . _WEB_ROOT_ADMIN . '/khach-hang.html?id=' . $cus['MaKhachHang'] . '&status=0">Khóa</a>';
                                    } else {
                                        echo '<a href="' . _WEB_ROOT_ADMIN . '/khach-hang.html?id=' . $cus['MaKhachHang'] . '&status=1" class="text-danger">Kích hoạt</a>';
                                    }
                                    ?>

                                </td>
                                <td><?= $cus['DiaChi'] ?></td>
                                <td><?= $cus['NgayTao'] ?></td>
                                <td class="text-center">
                                    <button type="button" class="btn btn-warning">VIP</button>
                                </td>


                            </tr>
                        <?php
                        endforeach;
                    else:
                        ?>
                        <tr>
                            <td colspan="8">
                                <div class="alert alert-secondary text-center" role="alert">
                                    Không có khách hàng
                                </div>
                            </td>
                        </tr>
                    <?php
                    endif
                    ?>
                </tbody>
            </table>
            <?php echo $pagination->createLinks() ?>
    </section>
</body>