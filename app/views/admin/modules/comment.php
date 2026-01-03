
<?php

if (!empty($id_pro)):
$idArr = $id_pro[0];
endif;
?>
<div class="container ">
  <div class="card mb-4 p-4">
    <?= (!empty($msg)) ? $msg : ''; ?>
    <div class="d-flex justify-content-between align-items-center mb-3">
      <form class="d-flex" style="width: 300px;">
        <input class="form-control me-2" name="key" type="search" placeholder="Tìm kiếm..." aria-label="Search">
        <button class="btn btn-primary" type="submit">Tìm</button>
      </form>
    </div>
    <div class="table-responsive">
      <table class="table align-middle table-bordered table-hover">
        <thead class="table-light">
          <tr>
            <th scope="col">Mã đơn</th>
            <th scope="col">Tên khách hàng</th>
            <th scope="col">Email</th>
            <th scope="col">Nội dung đánh giá</th>
            <th scope="col">Sao</th>
            <th scope="col">Trạng thái</th>
            <th scope="col" class="text-center">Hành động</th>
          </tr>
        </thead>
        <tbody>

          <?php
          if (!empty($com_list)):
            foreach ($com_list as $value): 
            ?>
              <tr>
                <td>#<?= $value['IdOrder'] ?></td>
                <td><?= $value['HoTen'] ?></td>
                <td><?= $value['Email'] ?></td>
                <td><?= $value['BinhLuan'] ?></td>
                <td><?= $value['SoSao'] ?> <i class="fa fa-star"></i></td>
                <td class="text-center">
                  <?php
                  if (isset($value['status'])) {
                    if ($value['status'] == 1) {
                      echo '<span class="badge bg-success">Đã duyệt</span>';
                    } else {
                      echo '<span class="badge bg-danger">Không duyệt</span>';
                    }
                  }

                  if ($value['status'] == 1) {
                    echo '<a class="btn btn-sm btn-outline-danger ms-2" href="' . _WEB_ROOT_ADMIN . '/danh-gia.html?id=' . $value['MaDanhGia'] . '&status=0">Không duyệt</a>';
                  } else {
                    echo '<a class="btn btn-sm btn-outline-success ms-2" href="' . _WEB_ROOT_ADMIN . '/danh-gia.html?id=' . $value['MaDanhGia'] . '&status=1" class="text-danger">Duyệt</a>';
                  }
                  ?>
                </td>
                <td class="text-center">
                  <?php 
                    foreach($idArr as $item):
                      //if($item['MaDanhGia'] == $value['MaDanhGia']):
                  ?>
                  <a href="<?= _WEB_ROOT ?>/cua-hang/chi-tiet-<?= $item['MaSanPham'] ?>.html" target="_blank" class="btn btn-info btn-sm me-1" ><i class="bi bi-eye"></i> Xem</a>
                  <?php  endforeach; ?>
                  <a href="<?= _WEB_ROOT_ADMIN ?>/xoa-danh-gia.html?id=<?= $value['MaDanhGia'] ?>" class="btn btn-danger btn-sm"><i class="bi bi-trash3-fill"></i> Xóa</a>
                </td>
              </tr>
            <?php
            endforeach;
          else:
            ?>
            <tr>
              <td colspan="7">
                <div class="alert alert-secondary text-center" role="alert">
                  Không có bình luận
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
  </div>
</div>