<?php
require_once _DIR_ROOT.'/app/views/templates/client/layout/breadcrumb.php';
?>
<!-- Thank You Page Start -->
<div class="container py-5 text-center">
    <div class="card mx-auto p-5" style="max-width: 500px;">
        <div class="mb-4">
            <i class="fas fa-check-circle fa-4x text-success"></i>
        </div>
        <h2 class="mb-3">Cảm ơn bạn đã đặt hàng!</h2>
        <p class="mb-4">Đơn hàng của bạn đã được ghi nhận. Chúng tôi sẽ liên hệ và giao hàng trong thời gian sớm nhất.</p>
        <div class="d-flex justify-content-center gap-3">
            <a href="<?= _WEB_ROOT ?>" class="btn btn-outline-primary px-4 py-2">Quay về trang chủ</a>
            <a href="<?= _WEB_ROOT ?>/theo-doi-don-hang.html" class="btn btn-primary px-4 py-2">Theo dõi đơn hàng</a>
        </div>
    </div>
</div>
<!-- Thank You Page End -->
