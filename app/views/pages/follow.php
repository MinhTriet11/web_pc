<?php require_once _DIR_ROOT . '/app/views/templates/client/layout/breadcrumb.php'; ?>
<!-- Order Tracking Page Start -->
<div class="container py-5">
  <h2 class="mb-4 text-center">Theo dõi đơn hàng</h2>
  <!-- Thanh tìm kiếm -->
  <form class="mb-4" method="get" action="">
    <div class="input-group">
      <input type="text" class="form-control" name="key" placeholder="Tìm kiếm theo mã đơn, sản phẩm...">
      <button class="btn btn-primary" type="submit"><i class="fa fa-search"></i> Tìm kiếm</button>
    </div>
  </form>
  <?php if (!empty($dataProduct)) { ?>
    <!-- Danh sách đơn hàng dạng card -->
    <div class="row g-4 mb-4">
      <!-- ...thêm các đơn khác... -->
      <?php foreach ($dataProduct as $value): ?>
        <!-- Đơn hàng  -->
        <div class="col-md-6 col-lg-4">
          <div class="card h-100 shadow-sm">
            <div class="card-header bg-light">
              <span class="fw-bold">Mã đơn: <?= $value['IdOrder'] ?></span>
              <?php if ($value['TrangThai'] == 0): ?>
                <span class="float-end text-warning">Chờ xác nhận</span>
              <?php elseif ($value['TrangThai'] == 1): ?>
                <span class="float-end text-warning">Đang chuẩn bị hàng</span>
              <?php elseif ($value['TrangThai'] == 2): ?>
                <span class="float-end text-warning">Đang giao hàng</span>
              <?php elseif ($value['TrangThai'] == 3): ?>
                <span class="float-end text-success">Hoàn tất
                  <?php if($value['comment'] == 0): ?>
                  <button type="button" class="btn btn-success btn-sm ms-2" data-bs-toggle="modal" data-bs-target="#reviewModal<?= $value['IdOrder'] ?>">Đánh giá</button>
                  <?php else: ?>
                  <button type="button" class="btn btn-warning btn-sm ms-2" disabled data-bs-toggle="modal" data-bs-target="#reviewModal<?= $value['IdOrder'] ?>">Đã đánh giá</button>
                  <?php endif ?>
                </span>
              <?php elseif ($value['TrangThai'] == 4): ?>
                <span class="float-end text-danger">Đã hủy</span>
              <?php endif; ?>
            </div>
            <div class="card-body">
              <div class="mb-2"><strong>Ngày đặt:</strong> <?= $value['NgayDat'] ?></div>
              <div class="mb-2"><strong>Tổng tiền:</strong> <?= number_format($value['TongTien'], 0, ',', '.') . ' ₫' ?></div>
              <div class="mb-2"><strong>Sản phẩm:</strong></div>
              <ul class="list-unstyled">
                <?php
                foreach ($detailOder as $detail):
                  foreach ($detail as $item):
                    if ($item['MaDonHang'] == $value['MaDonHang']):
                ?>
                      <li class="d-flex align-items-center mb-2">
                        <img src="<?= _WEB_ROOT ?>/app/views/templates/client/img/<?= $item['URL'] ?>" alt="<?= $item['TenSanPham'] ?>" width="55" class="me-2 rounded">
                        <div>
                          <div><?= $item['TenSanPham'] ?></div>
                          <small><?= $item['SoLuong'] ?> x <?= number_format($item['Gia'], 0, ',', '.') . ' ₫' ?></small>
                        </div>
                      </li>
                <?php endif;
                  endforeach;
                endforeach; ?>
              </ul>
            </div>
            <div class="card-footer bg-white text-center">
              <?php
              if ($value['TrangThai'] != 4) {
                echo ($value['TrangThai'] == 0) ? '<a href="' . _WEB_ROOT . '/huy-don-' . $value['IdOrder'] . '.html" class="btn btn-danger btn-sm">Hủy đơn</a>' : '<span class="text-muted">Không thể hủy</span>';
              } else {
                echo '<span class="text-muted">Lí do</span>';
              }

              ?>
            </div>
          </div>
        </div>
        <!-- Modal đánh giá -->
        <div class="modal fade" id="reviewModal<?= $value['IdOrder'] ?>" tabindex="-1" aria-hidden="true">
          <div class="modal-dialog">
            <div class="modal-content">
              <div class="modal-header">
                <h5 class="modal-title">Đánh giá đơn hàng #<?= $value['IdOrder'] ?></h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Đóng"></button>
              </div>
              <form action="<?= _WEB_ROOT ?>/them-danh-gia.html" method="post">
                <div class="modal-body">

                  <div class="mb-3">
                    <label class="form-label">Nội dung đánh giá</label>
                    <textarea name="content" class="form-control" rows="3" required></textarea>
                  </div>
                  <div class="mb-3">
                    <label class="form-label">Đánh giá sao</label>
                    <div class="star-rating" data-order="<?= $value['IdOrder'] ?>">
                      <?php for($s=5;$s>=1;$s--): ?>
                        <input type="radio" id="star<?= $s ?>-<?= $value['IdOrder'] ?>" name="rating" value="<?= $s ?>">
                        <label for="star<?= $s ?>-<?= $value['IdOrder'] ?>" title="<?= $s ?> sao">★</label>
                      <?php endfor; ?>
                    </div>
                  </div>
                  <input type="hidden" name="order_id" value="<?= $value['IdOrder'] ?>">
                </div>
                <div class="modal-footer">
                  <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Đóng</button>
                  <button type="submit" class="btn btn-success">Gửi đánh giá</button>
                </div>
              </form>
            </div>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
    <!-- Khong có sản phẩm cần tìm -->
  <?php } elseif (isset($_GET['key']) && !empty($dataProduct)) { ?>
    <div class="text-center py-5">
      <img src="<?= _WEB_ROOT ?>/app/views/templates/client/img/empty-search.jpg" alt="Không tìm thấy" style="width:120px;">
      <h4 class="mt-3">Không tìm thấy đơn hàng phù hợp</h4>
      <p>Vui lòng kiểm tra lại từ khóa hoặc thử tìm kiếm khác.</p>
      <a href="<?= _WEB_ROOT ?>/theo-doi-don-hang.html" class="btn btn-primary px-4 py-2 mt-2">Quay lại danh sách đơn hàng</a>
    <?php } else { ?>
      <!-- tao trang ko co don hang -->
      <div class="text-center py-5">
        <img src="<?= _WEB_ROOT ?>/app/views/templates/client/img/empty-search.jpg" alt="Không có đơn hàng" style="width:120px;">
        <h4 class="mt-3">Bạn chưa có đơn hàng nào</h4>
        <p>Hãy bắt đầu mua sắm và đặt hàng ngay hôm nay!</p>
        <a href="<?= _WEB_ROOT ?>/cua-hang.html" class="btn btn-primary px-4 py-2 mt-2">Quay về cửa hàng</a>
      </div>
    <?php } ?>
    <!-- Phân trang -->
    <?php echo $pagination->createLinks('client') ?>
    <div class="text-center mt-4">
      <a href="<?php echo _WEB_ROOT ?>" class="btn btn-outline-primary px-4 py-2">Quay về trang chủ</a>
    </div>
    </div>


  <script>
  // Star rating interactivity: when a label is clicked, its radio input is checked and CSS keeps it lit (CSS already handles :checked ~ label)
  document.addEventListener('DOMContentLoaded', function(){
    // For each star-rating group, ensure clicking a label checks the input
    document.querySelectorAll('.star-rating').forEach(function(group){
      const order = group.getAttribute('data-order') || '';
      group.querySelectorAll('label').forEach(function(label){
        label.addEventListener('click', function(e){
          // clicking label will toggle the associated radio automatically; no extra JS needed
          // but we keep this hook to allow future enhancement (AJAX submit etc.)
          const forId = label.getAttribute('for');
          const input = document.getElementById(forId);
          if(input){ input.checked = true; }
        });
      });
    });
  });
  </script>