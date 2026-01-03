<body>
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-6">
                <?php
                ?>
                <h2 class="text-center">DANH MỤC</h2>
                <?= (!empty($msg))?$msg:false ?>
                <hr>
                <?php
                if (!empty($checkForm) && $checkForm == 'capnhat' ):
                    if (!empty($cate_detail)):
                ?>
                <form action="cap-nhat-danh-muc-<?= $cate_detail['MaDanhMuc'] ?>.html" method="post">
                    <div class="mb-3">
                        <label for="">Cập nhật</label>
                        <input type="text" name="name" value="<?= $cate_detail['TenDanhMuc'] ?>" class="form-control"
                            placeholder="Tên danh mục" id="">
                    </div>
                    <div class="d-flex justify-content-end ">
                        <a href="danh-muc.html" class="btn btn-success" style="margin-right: 5px;">Thêm danh mục</a>
                        <button type="submit" class="btn btn-primary ">Cập nhật</button>
                    </div>
                </form>
                <?php endif; else: ?>
                <form action="danh-muc.html" method="post">
                    <div class="mb-3">
                        <label for="">Tên danh mục</label>
                        <input type="text" name="name" class="form-control" placeholder="Tên danh mục" id="">
                    </div>
                    <div class="mb-3">
                        <p class="text-end"><button type="submit" class="btn btn-primary">Thêm danh mục</button></p>
                    </div>
                </form>
                <?php endif; ?>
            </div>

            <div class="col-6">
                <h2>Danh sách danh mục</h2>
                <hr>
                <form action="" method="get">
                    <div class="row">
                        <div class="col-9">
                            <input type="search" name="key" class="form-control" id="">
                        </div>

                        <div class="col-3">
                            <button type="submit" class="btn btn-primary">Tìm kiếm</button>
                            <!-- <input type="hidden" name="act" value="danhmuc"> -->
                        </div>
                    </div>
                    <br>
                </form>
                <table class="table">
                    <thead>
                        <tr>
                            <th>STT</th>
                            <th>Danh mục</th>
                            <th>Sửa</th>
                            <th>Xóa</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        if (!empty($cate_list)):
                            $id = 1;
                            foreach ($cate_list as $cate):
                        ?>
                        <tr>
                            <td><?php echo $id++; ?></td>
                            <td><?php echo $cate['TenDanhMuc']  ?></td>
                            <td>
                                <a class="btn btn-warning"
                                    href="cap-nhat-danh-muc-<?= $cate['MaDanhMuc'] ?>.html">Sửa</a>
                            </td>

                            <td>
                                <a class="btn btn-danger" onclick="return confirm('Bạn có chắc chắn muốn xóa không?')" href="xoa-danh-muc-<?= $cate['MaDanhMuc'] ?>.html">Xóa</a>
                            </td>
                        </tr>
                        <?php
                            endforeach;
                        else:
                        ?>
                        <tr>
                            <td colspan="4">
                                <div class="alert alert-secondary text-center" role="alert">
                                    Không có danh mục
                                </div>
                            </td>
                        </tr>
                        <?php
                        endif
                        ?>
                    </tbody>
                </table>
                <?php 
                echo $pagination->createLinks() ?>
            </div>

        </div>
    </div>
</body>