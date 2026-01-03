<body>
    <!-- Main content -->
<section class="content">
    <div class="container-fluid">
        
        <a href="them-san-pham.html" class="btn btn-primary btn-sm"><i class="fa fa-plus"></i> Thêm sản phẩm</a>
        
        <hr>
        <?= (!empty($msg))?$msg:''; ?>
        <form action="" method="get">
            <div class="row">
                <div class="col-3">
                    <select name="cate_id" class="form-control" id="">
                        <option value="0">Chọn danh mục</option>
                        <?php foreach($cate as $key=>$value): ?>
                        <option value="<?= $value['MaDanhMuc'] ?>" <?= (!empty($_GET['cate_id'])&& $_GET['cate_id']==$value['MaDanhMuc'])?'selected':false ?>><?= $value['TenDanhMuc'] ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-6">
                    <input type="search" class="form-control" value="" name="key" id="" placeholder="Sản phẩm cần tìm...">
                </div>
                <div class="col-3">
                    <button type="submit" class="btn btn-primary btn-block ">Tìm kiếm</button>
                </div>
            </div>
        </form>
        <hr>
        <?php
            // getMsg($msg, $type_msg);
        ?>
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th width="5%">STT</th>
                    <th width="5%">Ảnh</th>
                    <th width="10%">Tên</th>
                    <th width="10%">Giá</th>
                    <th width="10%">Danh mục</th>
                    <th width="15%">Mô tả</th>
                    <th width="10%">Số lượng</th>
                    <th width="10%">Xem</th>
                    <th width="10%">Sửa</th>
                    <th width="10%">Xóa</th>
                </tr>
            </thead>
            <tbody>
                <?php
                        if (!empty($pro_list)):
                            $id = 1;
                            foreach ($pro_list as $pro):
                        ?>
                <tr>
                    <td><?= $id++ ?></td>
                    <td>
                        <img src="<?= _WEB_ROOT.'/app/views/templates/client/img/'.  $pro['URL']  ?>" width="80px" alt="">
                    </td>
                    <td>
                        <?= $pro['TenSanPham'] ?>
                    </td>
                    <td width ="10%"><?= number_format($pro['Gia'], 0, ',', '.') . ' ₫'?></td>
                    <td><?= $pro['TenDanhMuc'] ?></td>
                    <td><?= $pro['MoTa'] ?></td>
                    <td class="text-center"><?= $pro['SoLuongTon'] ?></td>
                    <td class="text-center">
                        <a href="<?= _WEB_ROOT ?>/cua-hang/chi-tiet-<?= $pro['MaSanPham'] ?>.html" target="_blank" class="btn btn-primary btn-sm">Xem</a>
                    </td>
                    <td class="text-center"><a href="cap-nhat-san-pham-<?= $pro['MaSanPham'] ?>.html" class="btn btn-warning btn-sm"><i class="fa fa-edit"></i> Sửa</a></td>
                    <td class="text-center"><a href="xoa-san-pham-<?= $pro['MaSanPham'] ?>.html" onclick="return confirm('Bạn có chắc chắn muốn xóa không?')" class="btn btn-danger btn-sm"><i class="fa fa-trash"></i> Xóa</a></td>
                    
                </tr>
                <?php
                    endforeach;
                        else:
                        ?>
                        <tr>
                            <td colspan="10">
                                <div class="alert alert-secondary text-center" role="alert">
                                    Không có sản phẩm
                                </div>
                            </td>
                        </tr>
                <?php
                    endif
                ?>
            </tbody>
        </table>
        <?php echo $pagination->createLinks() ?>
        <hr>
    </section>
</body>