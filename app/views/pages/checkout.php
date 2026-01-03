<?php
require_once _DIR_ROOT . '/app/views/templates/client/layout/breadcrumb.php';
require_once _DIR_ROOT . '/app/views/templates/client/layout/searvices.php'; //check lại template để bỏ phần thừa 

?>

<!-- Checkout Page Start -->
<div class="container-fluid bg-light overflow-hidden py-5">
    <div class="container py-5">
        <h1 class="mb-4 wow fadeInUp" id="dk1" data-wow-delay="0.1s">Thông tin thanh toán</h1>
        <?= (!empty($msg))?$msg:false ?>
        <form action="<?= _WEB_ROOT ?>/xu-ly-check-out.html#dk1" method="post">
            <div class="row g-5">
                <div class="col-md-12 col-lg-6 col-xl-6 wow fadeInUp" data-wow-delay="0.1s">
                    <div class="form-item">
                        <label class="form-label my-3">Họ và tên<sup>*</sup></label>
                        <input name="name" value="<?= isset($userInfo['HoTen']) ? htmlspecialchars($userInfo['HoTen']) : '' ?>" type="text" class="form-control">
                    </div>
                    <div class="form-item">
                        <label class="form-label my-3">Email<sup>*</sup></label>
                        <input name="email" value="<?= isset($userInfo['Email']) ? htmlspecialchars($userInfo['Email']) : '' ?>" type="text" class="form-control">
                    </div>
                    <div class="form-item">
                        <label class="form-label my-3">Địa chỉ <sup>*</sup></label>
                        <input name="address" value="<?= isset($userInfo['DiaChi']) ? htmlspecialchars($userInfo['DiaChi']) : '' ?>" type="text" class="form-control" placeholder="Số nhà, tên đường">
                    </div>
                    <div class="form-item">
                        <label class="form-label my-3">Số điện thoại<sup>*</sup></label>
                        <input name="phone" value="<?= isset($userInfo['SoDienThoai']) ? htmlspecialchars($userInfo['SoDienThoai']) : '' ?>" type="tel" class="form-control">
                    </div>
                    <hr>
                    <div class="form-item">
                        <textarea name="content" class="form-control" spellcheck="false" cols="30" rows="11"
                            placeholder="Ghi chú đơn hàng (Không bắt buộc)"></textarea>
                    </div>
                </div>
                <div class="col-md-12 col-lg-6 col-xl-6 wow fadeInUp" data-wow-delay="0.3s">
                    <div class="table-responsive">
                        <table class="table">
                            <thead>
                                <tr class="text-center">
                                    <th scope="col">Ảnh</th>
                                    <th scope="col" class="text-start" style="padding-left: 7%;">Tên</th>
                                    <th scope="col">Giá</th>
                                    <th scope="col">Số Lượng</th>
                                    <th scope="col">Thành Tiền</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($dataProduct as $value): ?>
                                <tr class="text-center">
                                    <th scope="row">
                                        <img src="<?= _WEB_ROOT . '/app/views/templates/client/img/' . $value['URL'] ?>"
                                            width="80" alt="">
                                    </th>
                                    <td>
                                        <p class="py-4"><?= $value['TenSanPham'] ?></p>
                                    </td>
                                    <td>
                                        <p class="py-4"><?= number_format($value['Gia'], 0, ',', '.') . ' ₫'  ?>
                                        </p>
                                    </td>

                                    <td class="py-4"><?= $value['SoLuong'] ?></td>
                                    <td>
                                        <p class="py-4">
                                            <?= number_format($value['Gia'] * $value['SoLuong'], 0, ',', '.') . ' ₫' ?>
                                        </p>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                                <tr>
                                    <th scope="row">
                                    </th>
                                    <td class="py-4"></td>
                                    <td class="py-4"></td>
                                    <td class="py-4">
                                        <p class="mb-0 text-dark py-2">Tạm tính</p>
                                        <?php
                                        $total = 0;
                                        foreach ($dataProduct as $key=>$value):
                                            $total += $value['Gia'] * $value['SoLuong'];

                                            Session::data('sp_'.$key, $value['MaSanPham']);
                                            Session::data('sl_'.$key, $value['SoLuong']);
                                            Session::data('gia_'.$key, $value['Gia']);
                                        endforeach;
                                        Session::data('total', $total);
                                        ?>
                                    </td>
                                    <td class="py-4">
                                        <div class="py-2 text-center border-bottom border-top">
                                            <p class="mb-0 text-dark"><?= number_format($total, 0, ',', '.') . ' ₫' ?>
                                            </p>
                                        </div>
                                    </td>
                                </tr>
                                <tr>
                                    <th scope="row">
                                    </th>
                                    <td class="py-4">
                                        <p class="mb-0 text-dark py-4">Vận chuyển</p>
                                    </td>
                                    <td colspan="3" class="py-5">
                                        <!-- <div class="form-check text-start">
                                            <input type="checkbox" class="form-check-input bg-primary border-0"
                                                id="Shipping-1" name="Shipping-1" value="Shipping">
                                            <label class="form-check-label" for="Shipping-1">Miễn phí vận chuyển</label>
                                        </div> -->
                                        <div class="form-check text-start">
                                            <input type="checkbox" checked class="form-check-input bg-primary border-0"
                                                id="Shipping-2" name="Shipping-1" value="Shipping">
                                            <label class="form-check-label" for="Shipping-2">Phí cố định: 20.000
                                                ₫</label>
                                        </div>
                                        <!-- <div class="form-check text-start">
                                            <input type="checkbox" class="form-check-input bg-primary border-0"
                                                id="Shipping-3" name="Shipping-1" value="Shipping">
                                            <label class="form-check-label" for="Shipping-3">Nhận tại cửa hàng: 8.000
                                                ₫</label>
                                        </div> -->
                                    </td>
                                </tr>
                                <tr>
                                    <th scope="row">
                                    </th>
                                    <td class="py-4">
                                        <p class="mb-0 text-dark text-uppercase py-2">TỔNG CỘNG</p>
                                    </td>
                                    <td class="py-4"></td>
                                    <td class="py-4"></td>
                                    <td class="py-4">
                                        <div class="py-2 text-center border-bottom border-top">
                                            <p class="mb-0 text-dark"><?= number_format($total+20000, 0, ',', '.') . ' ₫' ?></p>
                                        </div>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                    <div class="row g-0 text-center align-items-center justify-content-center border-bottom py-2">
                        <div class="col-12">
                            <div class="form-check text-start my-2">
                                <input type="checkbox" class="form-check-input bg-primary border-0" id="Transfer-1"
                                    name="Transfer" value="Transfer">
                                <label class="form-check-label" for="Transfer-1">Chuyển khoản ngân hàng (chưa hỗ trợ)</label>
                            </div>
                            <p class="text-start text-dark">Vui lòng chuyển khoản vào tài khoản ngân hàng của chúng tôi.
                                Sử dụng mã đơn hàng làm nội dung chuyển khoản. Đơn hàng sẽ được giao khi chúng tôi nhận
                                được tiền.</p>
                        </div>
                    </div>
                    <div class="row g-4 text-center align-items-center justify-content-center border-bottom py-2">
                        <div class="col-12">
                            <div class="form-check text-start my-2">
                                <input type="checkbox" class="form-check-input bg-primary border-0" id="Delivery-1"
                                    name="Delivery" value="Delivery">
                                <label class="form-check-label" for="Delivery-1">Thanh toán khi nhận hàng</label>
                            </div>
                        </div>
                    </div>
                    <div class="row g-4 text-center align-items-center justify-content-center pt-4">
                        <button type="submit"
                            class="btn btn-primary border-secondary py-3 px-4 text-uppercase w-100 text-primary">Đặt
                            hàng</button>
                    </div>
                </div>
            </div>
        </form>
    </div>
</div>
<!-- Checkout Page End -->