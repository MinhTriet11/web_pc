<!-- Main content -->
<section class="content">
    <div class="container-fluid">
        <form action="" method="post" enctype="multipart/form-data">
            <div class="form-group">
                <?= (!empty($msg))?$msg:false ?>
                <label for="">Tên sản phẩm</label>
                <input type="text" class="form-control" placeholder="Tên sản phẩm..." value="" name="name" id="">
            </div>
            <div class="form-group">
                <label for="">Giá</label>
                <input type="text" class="form-control" placeholder="Giá..." value="" name="price" id="">

            </div>

            <div class="mb-3">
  <label for="formFileMultiple" class="form-label">Ảnh</label>
  <input class="form-control" name="url" type="file" id="formFileMultiple">
</div>

            <div class="form-group">
                <label for="">Danh mục</label>
                <select name="cate_id" class="form-control" id="">
                    <option value="0">Chọn danh mục</option>
                    <?php foreach($cate as $key=>$value): ?>
                    <option value="<?= $value['MaDanhMuc'] ?>"><?= $value['TenDanhMuc'] ?></option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="form-group">
                <label for="">Số lượng</label>
                <input type="text" class="form-control" placeholder="Số lượng" value="" name="SoLuongTon" id="">
            </div>

            <div class="form-group">
                <label for="">Mô tả ngắn</label>
                <textarea name="description" class="form-control " placeholder="Mô tả ngắn..."></textarea>

            </div>

            <div class="form-group">
                <label for="">Nội dung</label>
                <textarea name="content" class="form-control editor"></textarea>
            </div>

            <div class="btn-space pb-3">
                <a href="san-pham.html" class="btn btn-success">Quay lại</a>
                <button type="submit" class="btn btn-primary">Thêm mới</button>
            </div>
        </form>
    </div>
</section>