<?php 
require_once _DIR_ROOT.'/app/views/templates/client/layout/breadcrumb.php';

if(!empty($dataProduct)):
?>

<!-- Cart Page Start -->
<div class="container-fluid py-5">
    <div class="container py-5">
        <div class="table-responsive">
            <?= (!empty($msg))?$msg:false ?>
            <table class="table">
                <thead>
                    <tr>
                        <th scope="col">Ảnh</th>
                        <th scope="col">Tên</th>
                        <th scope="col">Giá</th>
                        <th scope="col">Số Lượng</th>
                        <th scope="col">Thành Tiền</th>
                        <th scope="col">Sửa</th>
                        <th scope="col">Xóa</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    if(!empty($dataProduct)):
                        foreach ($dataProduct as $value): 
                            if ($value['SoLuong'] != 0):
                    ?>
                    <tr>
                        <th scope="row">
                            <img src="<?= _WEB_ROOT.'/app/views/templates/client/img/'.$value['URL'] ?>" width="80"
                                alt="">
                        </th>
                        <td>
                            <p class="mb-0 py-4"><?= $value['TenSanPham'] ?></p>
                        </td>
                        <td>
                            <p class="mb-0 py-4"><?= number_format($value['Gia'], 0, ',', '.') . ' ₫'  ?></p>
                        </td>
                        <form action="cap-nhat-san-pham-<?= $value['MaSanPham'] ?>.html" method="get">
                            <td>
                                <div class="input-group quantity py-4" style="width: 100px;">
                                    <div class="input-group-btn">
                                        <button type="button"
                                            class="btn btn-sm btn-minus rounded-circle bg-light border">
                                            <i class="fa fa-minus"></i>
                                        </button>
                                    </div>
                                    <input type="text" class="form-control form-control-sm text-center border-0"
                                        name="SoLuong" value="<?= $value['SoLuong'] ?>">
                                    <div class="input-group-btn">
                                        <button type="button"
                                            class="btn btn-sm btn-plus rounded-circle bg-light border">
                                            <i class="fa fa-plus"></i>
                                        </button>
                                    </div>
                                </div>
                            </td>

                            <td>
                                <p class="mb-0 py-4">
                                    <?= number_format($value['Gia'] * $value['SoLuong'], 0, ',', '.') . ' ₫' ?></p>
                            </td>

                            <td class="py-4">
                                <button type="submit" class="btn btn-md rounded-circle bg-light border">
                                    <i class="fa fa-check text-success"></i>
                                </button>
                            </td>
                        </form>

                        <td class="py-4">
                            <button class="btn btn-md rounded-circle bg-light border">
                                <a href="xoa-san-pham-<?= $value['MaSanPham'] ?>.html"><i
                                        class="fa fa-times text-danger"></i></a>
                            </button>
                        </td>
                    </tr>
                    <?php
                            endif;
                        endforeach;
                    endif;
                    ?>
                </tbody>
            </table>
        </div>
        <div class="mt-5">
            <input type="text" class="border-0 border-bottom rounded me-5 py-3 mb-4" placeholder="Mã giảm giá">
            <button class="btn btn-primary rounded-pill px-4 py-3" type="button">Áp mã</button>
        </div>
        <div class="row g-4 justify-content-end">
            <div class="col-8"></div>
            <div class="col-sm-8 col-md-7 col-lg-6 col-xl-4">
                <div class="bg-light rounded">
                    <div class="p-4">
                        <h1 class="display-6 mb-4">Giỏ hàng <span class="fw-normal">Tổng</span></h1>
                        <div class="d-flex justify-content-between mb-4">
                            <h5 class="mb-0 me-4">Tạm tính:</h5>
                            <?php 
                                $total = 0;
                                foreach($dataProduct as $value):
                                    $total+=$value['Gia']*$value['SoLuong'];
                                endforeach;
                            ?>
                            <p class="mb-0"><?= number_format($total, 0, ',', '.') . ' ₫' ?></p>
                        </div>
                        <div class="d-flex justify-content-between">
                            <h5 class="mb-0 me-4">Phí vận chuyển</h5>
                            <div>
                                <p class="mb-0">Phí cố định: 20.000 ₫</p>
                            </div>
                        </div>
                        <p class="mb-0 text-end">Giao hàng tại Việt Nam.</p>
                    </div>
                    <div class="py-4 mb-4 border-top border-bottom d-flex justify-content-between">
                                <h5 class="mb-0 ps-4 me-4">Tổng cộng</h5>
                                <p class="mb-0 pe-4"><?= number_format($total+20000, 0, ',', '.') . ' ₫' ?></p>
                            </div>
                    <a href="<?= _WEB_ROOT ?>/thanh-toan.html" class="btn btn-primary rounded-pill px-4 py-3 text-uppercase mb-4 ms-4" >Tiến hành thanh toán</a>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- Cart Page End -->
<?php
else: 
?>


<div class="container py-5 text-center">
    <div class="card mx-auto p-5" style="max-width: 500px;">
        <div class="mb-4">
            <i class="fas fa-shopping-cart fa-4x text-secondary"></i>
        </div>
        <h2 class="mb-3">Giỏ hàng của bạn đang trống</h2>
        <p class="mb-4">Hãy thêm sản phẩm vào giỏ để tiếp tục mua sắm.</p>
        <a href="<?= _WEB_ROOT ?>/cua-hang.html" class="btn btn-primary px-4 py-2">Quay về cửa hàng</a>
    </div>
</div>


<?php 

endif;

?>