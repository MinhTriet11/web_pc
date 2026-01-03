<!-- Main content -->

<section class="content">
    <div class="container-fluid">
        <form action="" method="post" enctype="multipart/form-data">
            <div class="form-group">
                <?= (!empty($msg))?$msg:false ?>
                <label for="">Tên sản phẩm</label>
                <input type="text" class="form-control" placeholder="Tên sản phẩm..." value="<?= $pro_detail['TenSanPham'] ?>" name="name" id="">

            </div>
            <div class="form-group">
                <label for="">Giá</label>
                <input type="text" class="form-control" placeholder="Giá..." value="<?= $pro_detail['Gia'] ?>" name="price" id="">

            </div>
            
            <div class="row">
                <div class="col-10">
                    <label for="formFileMultiple" class="form-label">Ảnh mới</label>
                    <input class="form-control" value="<?= $pro_detail['URL'] ?>" name="url" type="file" id="formFileMultiple">
                    <input type="hidden" name="old_url" value="<?= $pro_detail['URL'] ?>">
                </div>

                <div class="col-2">
                    <label for="">Ảnh hiện tại</label>
                    <img src="<?= _WEB_ROOT.'/app/views/templates/client/img/'.$pro_detail['URL'] ?>" alt="Ảnh sản phẩm hiện tại" width="150px">
                </div>
                
            </div>
            <div class="form-group">
                <label for="">Danh mục</label>
                <select name="cate_id" class="form-control" id="">
                    <option value="0">Chọn danh mục</option>
                    <?php foreach($cate_list as $key=>$value): ?>
                    <option value="<?= $value['MaDanhMuc'] ?>" <?= ($value['MaDanhMuc']==$pro_detail['MaDanhMuc'])?'selected':false ?>><?= $value['TenDanhMuc'] ?></option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="form-group">
                <label for="">Số lượng</label>
                <input type="text" class="form-control" placeholder="Số lượng" value="<?= $pro_detail['SoLuongTon'] ?>" name="SoLuongTon" id="">
            </div>

            <div class="form-group">
                <label for="">Mô tả ngắn</label>
                <textarea name="description" class="form-control " placeholder="Mô tả ngắn..."><?= !empty($pro_detail['MoTa'])?$pro_detail['MoTa']:''; ?></textarea>

            </div>

            <div class="form-group">
                <label for="">Nội dung</label>
                <textarea name="content" class="form-control editor"><?= !empty($pro_detail['NoiDung'])?$pro_detail['NoiDung']:''; ?></textarea>
            </div>

            <div class="btn-space pb-3">
                <a href="san-pham.html" class="btn btn-success">Quay lại</a>
                <button type="submit" class="btn btn-primary">Cập nhật</button>
            </div>
        </form>
    </div>
</section>