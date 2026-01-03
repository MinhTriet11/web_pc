<?php

require_once _DIR_ROOT . '/app/views/templates/client/layout/breadcrumb.php';
require_once _DIR_ROOT . '/app/views/templates/client/layout/searvices.php';

?>

<!-- Bestseller Products Start -->
<div class="container-fluid products pt-5">
    <div class="container products-mini py-5">
        <div class="mx-auto text-center mb-5" style="max-width: 700px;">
            <h4 class="text-primary mb-4 border-bottom border-primary border-2 d-inline-block p-2 title-border-radius wow fadeInUp" data-wow-delay="0.1s">Sản phẩm bán chạy</h4>
            <p class="mb-0 wow fadeInUp" data-wow-delay="0.2s">Những sản phẩm được khách hàng lựa chọn nhiều nhất, chất lượng đảm bảo và giá tốt nhất.</p>
        </div>
        <div class="row g-4">
            <?php $count = 0;
            foreach ($dataProduct as $value): $count++; ?>
                <div class="col-md-6 col-lg-6 col-xl-4 wow fadeInUp" data-wow-delay="0.1s">
                    <div class="products-mini-item border">
                        <div class="row g-0">
                            <div class="col-5">
                                <div class="products-mini-img border-end h-100">
                                    <img src="<?php echo _WEB_ROOT ?>/app/views/templates/client/img/<?= $value['URL'] ?>" class="img-fluid w-100 h-100" alt="Image">
                                    <div class="products-mini-icon rounded-circle bg-primary">
                                        <a href="#"><i class="fa fa-eye fa-1x text-white"></i></a>
                                    </div>
                                </div>
                            </div>
                            <div class="col-7">
                                <div class="products-mini-content p-3">
                                    <a href="#" class="d-block mb-2"><?= $value['TenDanhMuc'] ?></a>
                                    <a href="#" class="d-block h4"><?= $value['TenSanPham'] ?></a>
                                    <del class="me-2 fs-5"><?= ($value['GiaKhuyenMai'] == 0) ? '' : number_format($value['GiaKhuyenMai'], 0, ',', '.') . ' ₫'  ?></del>
                                    <span class="text-primary fs-5"><?= number_format($value['Gia'], 0, ',', '.') . ' ₫'  ?></span>
                                </div>
                            </div>
                        </div>
                        <div class="products-mini-add border p-3">
                            <a href="<?php echo _WEB_ROOT ?>/them-gio-hang-<?= $value['MaSanPham'] ?>.html" class="btn btn-primary border-secondary rounded-pill py-2 px-4"><i class="fas fa-shopping-cart me-2"></i> Thêm vào giỏ hàng</a>
                            <div class="d-flex">
                                <a href="#" class="text-primary d-flex align-items-center justify-content-center me-3"><span class="rounded-circle btn-sm-square border"><i class="fas fa-random"></i></i></a>
                                <a href="#" class="text-primary d-flex align-items-center justify-content-center me-0"><span class="rounded-circle btn-sm-square border"><i class="fas fa-heart"></i></a>
                            </div>
                        </div>
                    </div>
                </div>
            <?php
                if ($count == 6) {
                    break;
                }
            endforeach; ?>
        </div>
    </div>
</div>
<!-- Bestseller Products End -->


<!-- Our Products Start -->
<div class="container-fluid product pt-5">
    <div class="container py-5">
        <div class="tab-class">
            <div class="row g-4">
                <div class="col-lg-4 text-start wow fadeInLeft" data-wow-delay="0.1s">
                    <h1>Sản phẩm của DT-zone</h1>
                </div>
                <div class="col-lg-8 text-end wow fadeInRight" data-wow-delay="0.1s">
                    <ul class="nav nav-pills d-inline-flex text-center mb-5">
                        <li class="nav-item mb-4">
                            <a class="d-flex mx-2 py-2 bg-light rounded-pill active" data-bs-toggle="pill" href="#tab-1">
                                <span class="text-dark" style="width: 130px;">Tất cả sản phẩm</span>
                            </a>
                        </li>
                        <li class="nav-item mb-4">
                            <a class="d-flex py-2 mx-2 bg-light rounded-pill" data-bs-toggle="pill" href="#tab-2">
                                <span class="text-dark" style="width: 130px;">Hàng mới về</span>
                            </a>
                        </li>
                        <li class="nav-item mb-4">
                            <a class="d-flex mx-2 py-2 bg-light rounded-pill" data-bs-toggle="pill" href="#tab-3">
                                <span class="text-dark" style="width: 130px;">Nổi bật</span>
                            </a>
                        </li>
                        <li class="nav-item mb-4">
                            <a class="d-flex mx-2 py-2 bg-light rounded-pill" data-bs-toggle="pill" href="#tab-4">
                                <span class="text-dark" style="width: 130px;">Bán chạy nhất</span>
                            </a>
                        </li>
                    </ul>
                </div>
            </div>
            <div class="tab-content">
                <div id="tab-1" class="tab-pane fade show p-0 active">
                    <div class="row g-4">
                        <?php
                        $count = 0;
                        foreach ($dataProduct as $key => $value): $count++;
                        ?>
                            <div class="col-md-6 col-lg-4 col-xl-3">
                                <div class="product-item rounded wow fadeInUp" data-wow-delay="0.1s">
                                    <div class="product-item-inner border rounded">
                                        <div class="product-item-inner-item">
                                            <img src="<?php echo _WEB_ROOT ?>/app/views/templates/client/img/<?= $value['URL'] ?>" class="img-fluid w-100 rounded-top" alt="">
                                            <div class="product-sale">Mới</div>
                                            <div class="product-details">
                                                <a href="<?php echo _WEB_ROOT ?>/cua-hang/chi-tiet-<?= $value['MaSanPham']  ?>.html"><i class="fa fa-eye fa-1x"></i></a>
                                            </div>
                                        </div>
                                        <div class="text-center rounded-bottom p-4">
                                            <a href="<?php echo _WEB_ROOT ?>/them-gio-hang-<?= $value['MaSanPham'] ?>.html" class="d-block mb-2"><?= $value['TenDanhMuc'] ?></a>
                                            <a href="<?php echo _WEB_ROOT ?>/cua-hang/chi-tiet-<?= $value['MaSanPham']  ?>.html" class="d-block h4"><?= $value['TenSanPham'] ?></a>
                                            <del class="me-2 fs-5"><?= ($value['GiaKhuyenMai']==0)?'':number_format($value['GiaKhuyenMai'], 0, ',', '.') . ' ₫'  ?></del>
                                            <span class="text-primary fs-5"><?= number_format($value['Gia'], 0, ',', '.') . ' ₫'  ?></span>
                                        </div>
                                    </div>
                                    <div class="product-item-add border border-top-0 rounded-bottom text-center p-4 pt-0">
                                        <a href="<?php echo _WEB_ROOT ?>/them-gio-hang-<?= $value['MaSanPham'] ?>.html" class="btn btn-primary border-secondary rounded-pill py-2 px-4 mb-4"><i class="fas fa-shopping-cart me-2"></i> Thêm vào giỏ hàng</a>
                                        <div class="d-flex justify-content-between align-items-center">
                                            <div class="d-flex">
                                                <i class="fas fa-star text-primary"></i>
                                                <i class="fas fa-star text-primary"></i>
                                                <i class="fas fa-star text-primary"></i>
                                                <i class="fas fa-star text-primary"></i>
                                                <i class="fas fa-star"></i>
                                            </div>
                                            <div class="d-flex">
                                                <a href="#" class="text-primary d-flex align-items-center justify-content-center me-3"><span class="rounded-circle btn-sm-square border"><i class="fas fa-random"></i></i></a>
                                                <a href="#" class="text-primary d-flex align-items-center justify-content-center me-0"><span class="rounded-circle btn-sm-square border"><i class="fas fa-heart"></i></a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                        <?php
                            if ($count == 8) {
                                break;
                            }
                        endforeach; ?>
                    </div>
                </div>
                <div id="tab-2" class="tab-pane fade show p-0">
                    <div class="row g-4">
                        <?php
                        $count = 0;
                        foreach ($dataProduct as $key => $value): $count++;
                        ?>
                            <div class="col-md-6 col-lg-4 col-xl-3">
                                <div class="product-item rounded wow fadeInUp" data-wow-delay="0.1s">
                                    <div class="product-item-inner border rounded">
                                        <div class="product-item-inner-item">
                                            <img src="<?php echo _WEB_ROOT ?>/app/views/templates/client/img/<?= $value['URL'] ?>" class="img-fluid w-100 rounded-top" alt="">
                                            <div class="product-new">Mới</div>
                                            <div class="product-details">
                                                <a href="<?php echo _WEB_ROOT ?>/cua-hang/chi-tiet-<?= $value['MaSanPham']  ?>.html"><i class="fa fa-eye fa-1x"></i></a>
                                            </div>
                                        </div>
                                        <div class="text-center rounded-bottom p-4">
                                            <a href="#" class="d-block mb-2"><?= $value['TenDanhMuc'] ?></a>
                                            <a href="<?php echo _WEB_ROOT ?>/cua-hang/chi-tiet-<?= $value['MaSanPham']  ?>.html" class="d-block h4"><?= $value['TenSanPham'] ?></a>
                                            <del class="me-2 fs-5"><?= ($value['GiaKhuyenMai']==0)?'':number_format($value['GiaKhuyenMai'], 0, ',', '.') . ' ₫'  ?></del>
                                            <span class="text-primary fs-5"><?= number_format($value['Gia'], 0, ',', '.') . ' ₫'  ?></span>
                                        </div>
                                    </div>
                                    <div class="product-item-add border border-top-0 rounded-bottom text-center p-4 pt-0">
                                        <a href="<?php echo _WEB_ROOT ?>/them-gio-hang-<?= $value['MaSanPham'] ?>.html" class="btn btn-primary border-secondary rounded-pill py-2 px-4 mb-4"><i class="fas fa-shopping-cart me-2"></i> Thêm vào giỏ hàng</a>
                                        <div class="d-flex justify-content-between align-items-center">
                                            <div class="d-flex">
                                                <i class="fas fa-star text-primary"></i>
                                                <i class="fas fa-star text-primary"></i>
                                                <i class="fas fa-star text-primary"></i>
                                                <i class="fas fa-star text-primary"></i>
                                                <i class="fas fa-star"></i>
                                            </div>
                                            <div class="d-flex">
                                                <a href="#" class="text-primary d-flex align-items-center justify-content-center me-3"><span class="rounded-circle btn-sm-square border"><i class="fas fa-random"></i></i></a>
                                                <a href="#" class="text-primary d-flex align-items-center justify-content-center me-0"><span class="rounded-circle btn-sm-square border"><i class="fas fa-heart"></i></a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                        <?php
                            if ($count == 8) {
                                break;
                            }
                        endforeach; ?>
                    </div>
                </div>
                <div id="tab-3" class="tab-pane fade show p-0">
                    <div class="row g-4">
                        <?php
                        $count = 0;
                        foreach ($dataProduct as $key => $value): $count++;
                        ?>
                            <div class="col-md-6 col-lg-4 col-xl-3">
                                <div class="product-item rounded wow fadeInUp" data-wow-delay="0.1s">
                                    <div class="product-item-inner border rounded">
                                        <div class="product-item-inner-item">
                                            <img src="<?php echo _WEB_ROOT ?>/app/views/templates/client/img/<?= $value['URL'] ?>" class="img-fluid w-100 rounded-top" alt="">
                                            <div class="product-new">Mới</div>
                                            <div class="product-details">
                                                <a href="<?php echo _WEB_ROOT ?>/cua-hang/chi-tiet-<?= $value['MaSanPham']  ?>.html"><i class="fa fa-eye fa-1x"></i></a>
                                            </div>
                                        </div>
                                        <div class="text-center rounded-bottom p-4">
                                            <a href="#" class="d-block mb-2"><?= $value['TenDanhMuc'] ?></a>
                                            <a href="<?php echo _WEB_ROOT ?>/cua-hang/chi-tiet-<?= $value['MaSanPham']  ?>.html" class="d-block h4"><?= $value['TenSanPham'] ?></a>
                                            <del class="me-2 fs-5"><?= ($value['GiaKhuyenMai']==0)?'':number_format($value['GiaKhuyenMai'], 0, ',', '.') . ' ₫'  ?></del>
                                            <span class="text-primary fs-5"><?= number_format($value['Gia'], 0, ',', '.') . ' ₫'  ?></span>
                                        </div>
                                    </div>
                                    <div class="product-item-add border border-top-0 rounded-bottom text-center p-4 pt-0">
                                        <a href="<?php echo _WEB_ROOT ?>/them-gio-hang-<?= $value['MaSanPham'] ?>.html" class="btn btn-primary border-secondary rounded-pill py-2 px-4 mb-4"><i class="fas fa-shopping-cart me-2"></i> Thêm vào giỏ hàng</a>
                                        <div class="d-flex justify-content-between align-items-center">
                                            <div class="d-flex">
                                                <i class="fas fa-star text-primary"></i>
                                                <i class="fas fa-star text-primary"></i>
                                                <i class="fas fa-star text-primary"></i>
                                                <i class="fas fa-star text-primary"></i>
                                                <i class="fas fa-star"></i>
                                            </div>
                                            <div class="d-flex">
                                                <a href="#" class="text-primary d-flex align-items-center justify-content-center me-3"><span class="rounded-circle btn-sm-square border"><i class="fas fa-random"></i></i></a>
                                                <a href="#" class="text-primary d-flex align-items-center justify-content-center me-0"><span class="rounded-circle btn-sm-square border"><i class="fas fa-heart"></i></a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                        <?php
                            if ($count == 8) {
                                break;
                            }
                        endforeach; ?>
                    </div>
                </div>
                <div id="tab-4" class="tab-pane fade show p-0">
                    <div class="row g-4">
                        <?php
                        $count = 0;
                        foreach ($dataProduct as $key => $value): $count++;
                        ?>
                            <div class="col-md-6 col-lg-4 col-xl-3">
                                <div class="product-item rounded wow fadeInUp" data-wow-delay="0.1s">
                                    <div class="product-item-inner border rounded">
                                        <div class="product-item-inner-item">
                                            <img src="<?php echo _WEB_ROOT ?>/app/views/templates/client/img/<?= $value['URL'] ?>" class="img-fluid w-100 rounded-top" alt="">
                                            <div class="product-new">Mới</div>
                                            <div class="product-details">
                                                <a href="<?php echo _WEB_ROOT ?>/cua-hang/chi-tiet-<?= $value['MaSanPham'] ?>.html"><i class="fa fa-eye fa-1x"></i></a>
                                            </div>
                                        </div>
                                        <div class="text-center rounded-bottom p-4">
                                            <a href="#" class="d-block mb-2"><?= $value['TenDanhMuc'] ?></a>
                                            <a href="<?php echo _WEB_ROOT ?>/cua-hang/chi-tiet-<?= $value['MaSanPham']  ?>.html" class="d-block h4"><?= $value['TenSanPham'] ?></a>
                                            <del class="me-2 fs-5"><?= ($value['GiaKhuyenMai']==0)?'':number_format($value['GiaKhuyenMai'], 0, ',', '.') . ' ₫'  ?></del>
                                            <span class="text-primary fs-5"><?= number_format($value['Gia'], 0, ',', '.') . ' ₫'  ?></span>
                                        </div>
                                    </div>
                                    <div class="product-item-add border border-top-0 rounded-bottom text-center p-4 pt-0">
                                        <a href="<?php echo _WEB_ROOT ?>/them-gio-hang-<?= $value['MaSanPham'] ?>.html" class="btn btn-primary border-secondary rounded-pill py-2 px-4 mb-4"><i class="fas fa-shopping-cart me-2"></i> Thêm vào giỏ hàng</a>
                                        <div class="d-flex justify-content-between align-items-center">
                                            <div class="d-flex">
                                                <i class="fas fa-star text-primary"></i>
                                                <i class="fas fa-star text-primary"></i>
                                                <i class="fas fa-star text-primary"></i>
                                                <i class="fas fa-star text-primary"></i>
                                                <i class="fas fa-star"></i>
                                            </div>
                                            <div class="d-flex">
                                                <a href="#" class="text-primary d-flex align-items-center justify-content-center me-3"><span class="rounded-circle btn-sm-square border"><i class="fas fa-random"></i></i></a>
                                                <a href="#" class="text-primary d-flex align-items-center justify-content-center me-0"><span class="rounded-circle btn-sm-square border"><i class="fas fa-heart"></i></a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                        <?php
                            if ($count == 8) {
                                break;
                            }
                        endforeach; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- Our Products End -->



<?php require_once _DIR_ROOT . '/app/views/templates/client/layout/baner.php'; ?>