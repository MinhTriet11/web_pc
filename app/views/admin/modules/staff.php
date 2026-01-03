<?php 
if (!empty(Session::data('login_token'))){
    $admin_id = Session::data('login_token')['admin_id'];
}
?>
<body>
    <!-- Main content -->
    <section class="content">
        <div class="container-fluid">
                <h2 class="mb-4 text-center">Quản lý nhân viên</h2>
                <?= (!empty($msg)) ? $msg : ''; ?>
            <form action="" method="get">
                <div class="row">
                    <div class="col-9">
                        <input type="search" class="form-control" value="" name="key" id=""
                            placeholder="Nhân viên cần tìm">
                    </div>
                    <div class="col-3">
                        <button type="submit" class="btn btn-primary btn-block ">Tìm kiếm</button>
                    </div>
                </div>
            </form>
            <hr>
                <div class="card p-4">
                    <table class="table table-bordered align-middle">
                        <thead class="table-light">
                            <tr>
                                <th>Họ tên</th>
                                <th>Email</th>
                                <th>Số điện thoại</th>
                                <th>Trạng thái</th>
                                <th>Hành động</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php 
                            if (!empty($admin_list)):
                            foreach ($admin_list as $value):
                             ?>
                            <tr>
                                <td><?= $value['HoTen'] ?></td>
                                <td><?= $value['email'] ?></td>
                                <td><?= $value['Phone'] ?></td>
                                <td>
                                    <?php
                                    if (isset($value['status'])) {
                                        if ($value['status'] == 1) {
                                            echo '<span class="badge bg-success">Kích hoạt</span>';
                                        } else {
                                            echo '<span class="badge bg-danger">Đã khóa</span>';
                                        }
                                    }

                                    if ($value['status'] == 1) {
                                        if ($admin_id == $value['MaAdmin']) {
                                            echo '<a class="btn btn-sm btn-outline-danger ms-2  disabled" aria-disabled="true" href="' . _WEB_ROOT_ADMIN . '/nhan-vien.html?id=' . $value['MaAdmin'] . '&status=0">Khóa</a>';
                                        } else {
                                            echo '<a class="btn btn-sm btn-outline-danger ms-2" href="' . _WEB_ROOT_ADMIN . '/nhan-vien.html?id=' . $value['MaAdmin'] . '&status=0">Khóa</a>';
                                        }
                                        
                                    } else {
                                        echo '<a class="btn btn-sm btn-outline-success ms-2" href="' . _WEB_ROOT_ADMIN . '/nhan-vien.html?id=' . $value['MaAdmin'] . '&status=1" class="text-danger">Kích hoạt</a>';
                                    }
                                    ?>
                                </td>
                                <td class="text-center">
                                    <a href=" <?= _WEB_ROOT_ADMIN ?>/xoa-nhan-vien.html?id=<?= $value['MaAdmin']?>" class="btn btn-sm btn-danger text">Xóa</a>
                                </td>
                            </tr>
                            <?php
                        endforeach;
                    else:
                        ?>
                        <tr>
                            <td colspan="8">
                                <div class="alert alert-secondary text-center" role="alert">
                                    Không có nhân viên
                                </div>
                            </td>
                        </tr>
                    <?php
                    endif
                    ?>
                        </tbody>
                    </table>
                    <?php echo $pagination->createLinks() ?>
                </div>
        
    </section>
</body>