<?php 
$data = array_chunk($dataProduct, 3); //chia mang ra thanh tung mang con voi so phan tu bang nhau 
?>

<!-- Carousel Start -->
        <div class="container-fluid carousel bg-light px-0">
            <div class="row g-0 justify-content-end">
                <div class="col-12 col-lg-7 col-xl-9">
                    <div class="header-carousel owl-carousel bg-light py-5">
                        <div class="row g-0 header-carousel-item align-items-center">
                            <div class="col-xl-6 carousel-img wow fadeInLeft" data-wow-delay="0.1s">
                                <img src="<?php echo _WEB_ROOT ?>/app/views/templates/client/img/carousel-1.png" class="img-fluid w-100" alt="Image">
                            </div>
                            <div class="col-xl-6 carousel-content p-4">
                                <h4 class="text-uppercase fw-bold mb-4 wow fadeInRight" data-wow-delay="0.1s" style="letter-spacing: 3px;">Tiết kiệm lên đến 50%</h4>
                                <h1 class="display-3 text-capitalize mb-4 wow fadeInRight" data-wow-delay="0.3s">Áp dụng cho laptop, máy tính để bàn được chọn</h1>
                                <p class="text-dark wow fadeInRight" data-wow-delay="0.5s">Áp dụng điều khoản và điều kiện</p>
                                <a class="btn btn-primary rounded-pill py-3 px-5 wow fadeInRight" data-wow-delay="0.7s" href="#">Mua ngay</a>
                            </div>
                        </div>
                        <div class="row g-0 header-carousel-item align-items-center">
                            <div class="col-xl-6 carousel-img wow fadeInLeft" data-wow-delay="0.1s">
                                <img src="<?php echo _WEB_ROOT ?>/app/views/templates/client/img/carousel-2.png" class="img-fluid w-100" alt="Image">
                            </div>
                            <div class="col-xl-6 carousel-content p-4">
                                <h4 class="text-uppercase fw-bold mb-4 wow fadeInRight" data-wow-delay="0.1s" style="letter-spacing: 3px;">Tiết kiệm lên đến 50%</h4>
                                <h1 class="display-3 text-capitalize mb-4 wow fadeInRight" data-wow-delay="0.3s">Áp dụng cho laptop, máy tính để bàn được chọn</h1>
                                <p class="text-dark wow fadeInRight" data-wow-delay="0.5s">Áp dụng điều khoản và điều kiện</p>
                                <a class="btn btn-primary rounded-pill py-3 px-5 wow fadeInRight" data-wow-delay="0.7s" href="cua-hang.html">Mua ngay</a>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-12 col-lg-5 col-xl-3 wow fadeInRight" data-wow-delay="0.1s">
                    <div class="carousel-header-banner h-100">
                        <img src="<?php echo _WEB_ROOT ?>/app/views/templates/client/img/messi.jpeg" class="img-fluid w-100 h-100" style="object-fit: cover;" alt="Image">
                        <div class="carousel-banner-offer">
                            <p class="bg-primary text-white rounded fs-5 py-2 px-4 mb-0 me-3">Tiết kiệm 10%</p>
                            <p class="text-primary fs-5 fw-bold mb-0">Ưu đãi đặc biệt</p>
                        </div>
                        <div class="carousel-banner">
                            <div class="carousel-banner-content text-center p-4">
                                <a href="#" class="d-block mb-2">Máy tính</a>
                                <a href="#" class="d-block text-white fs-3">Màn hình Asus <br> VG279QE5A-R 27</a>
                                <del class="me-2 text-white fs-5">3.190.000₫</del>
                                <span class="text-primary fs-5">2.999.000₫</span>
                            </div>
                            <a href="#" class="btn btn-primary rounded-pill py-2 px-4"><i class="fas fa-shopping-cart me-2"></i> Mua ngay</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- Carousel End -->

<?php require_once _DIR_ROOT.'/app/views/templates/client/layout/searvices.php'; ?>
<?php require_once _DIR_ROOT.'/app/views/templates/client/layout/offer.php'; ?>


        <!-- Our Products Start -->
        <div class="container-fluid product py-5">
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
                                foreach ($dataProduct as $key=>$value):
                                    $count++;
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
                                        if($count==8){
                                            break;
                                        }
                                    endforeach;
                                    
                                ?>
                            </div>
                        </div>
                        <div id="tab-2" class="tab-pane fade show p-0">
                            <div class="row g-4">
                                <?php 
                                $count = 0;
                                foreach ($dataProduct as $key=>$value):
                                    $count++;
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
                                    if($count==8){
                                            break;
                                        }
                                    endforeach; ?>
                            </div>
                        </div>
                        <div id="tab-3" class="tab-pane fade show p-0">
                            <div class="row g-4">
                                <?php 
                                $count = 0;
                                foreach ($dataProduct as $key=>$value):
                                    $count++;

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
                                    if($count==8){
                                            break;
                                        }
                                    endforeach; ?>
                            </div>
                        </div>
                        <div id="tab-4" class="tab-pane fade show p-0">
                            <div class="row g-4">
                                <?php 
                                $count = 0;
                                foreach ($dataProduct as $key=>$value):
                                    $count++;

                                ?>
                                <div class="col-md-6 col-lg-4 col-xl-3">
                                    <div class="product-item rounded wow fadeInUp" data-wow-delay="0.1s">
                                        <div class="product-item-inner border rounded">
                                            <div class="product-item-inner-item">
                                                <img src="<?php echo _WEB_ROOT ?>/app/views/templates/client/img/<?= $value['URL'] ?>" class="img-fluid w-100 rounded-top" alt="">
                                                <div class="product-new">Mới</div>
                                                <div class="product-details">
                                                    <a href="<?php echo _WEB_ROOT ?>/cua-hang/chi-tiet-<?= $value['MaSanPham']?>.html"><i class="fa fa-eye fa-1x"></i></a>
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
                                    if($count==8){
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


<?php require_once _DIR_ROOT.'/app/views/templates/client/layout/baner.php'; ?>

        <!-- Product List Satrt -->
        <div class="container-fluid products productList overflow-hidden">
            <div class="container products-mini py-5">
                <div class="mx-auto text-center mb-5" style="max-width: 900px;">
                    <h4 class="text-primary border-bottom border-primary border-2 d-inline-block p-2 title-border-radius wow fadeInUp" data-wow-delay="0.1s">Sản phẩm</h4>
                    <h1 class="mb-0 display-3 wow fadeInUp" data-wow-delay="0.3s">Tất cả sản phẩm</h1>
                </div>
                <div class="productList-carousel owl-carousel pt-4 wow fadeInUp" data-wow-delay="0.3s">
                    
                    <?php foreach ($data as $dataSlide): ?>
                    
                    <div class="productImg-carousel owl-carousel productList-item">
                    
                    <?php  foreach($dataSlide as $key=>$value):  ?>
                        <div class="productImg-item products-mini-item border">
                            <div class="row g-0">
                                <div class="col-5">
                                    <div class="products-mini-img border-end h-100">
                                        <img src="<?php echo _WEB_ROOT ?>/app/views/templates/client/img/<?= $value['URL'] ?>" class="img-fluid w-100 h-100" alt="Image">
                                        <div class="products-mini-icon rounded-circle bg-primary">
                                            <a href="<?php echo _WEB_ROOT ?>/cua-hang/chi-tiet-<?= $value['MaSanPham']  ?>.html"><i class="fa fa-eye fa-1x text-white"></i></a>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-7">
                                    <div class="products-mini-content p-3">
                                        <a href="#" class="d-block mb-2"><?= $value['TenDanhMuc'] ?></a>
                                        <a href="<?php echo _WEB_ROOT ?>/cua-hang/chi-tiet-<?= $value['MaSanPham']  ?>.html" class="d-block h4"><?= $value['TenSanPham'] ?></a>
                                        <del class="me-2 fs-5"><?= ($value['GiaKhuyenMai']==0)?'':number_format($value['GiaKhuyenMai'], 0, ',', '.') . ' ₫<br/>'  ?></del>
                                        <span class="text-primary fs-5"><?= number_format($value['Gia'], 0, ',', '.') . ' ₫'  ?></span>
                                    </div>
                                </div>
                            </div>
                            <div class="products-mini-add border p-3">
                                <a href="<?php echo _WEB_ROOT ?>/them-gio-hang-<?= $value['MaSanPham'] ?>.html" class="btn btn-primary border-secondary rounded-pill py-2 px-4"><i class="fas fa-shopping-cart me-2"></i>Thêm vào giỏ hàng</a>
                                <div class="d-flex">
                                    <a href="#" class="text-primary d-flex align-items-center justify-content-center me-3"><span class="rounded-circle btn-sm-square border"><i class="fas fa-random"></i></i></a>
                                    <a href="#" class="text-primary d-flex align-items-center justify-content-center me-0"><span class="rounded-circle btn-sm-square border"><i class="fas fa-heart"></i></a>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
        <!-- Product List End -->

        <!-- Bestseller Products Start -->
        <div class="container-fluid products pb-5">
            <div class="container products-mini py-5">
                <div class="mx-auto text-center mb-5" style="max-width: 700px;">
                    <h4 class="text-primary mb-4 border-bottom border-primary border-2 d-inline-block p-2 title-border-radius wow fadeInUp" data-wow-delay="0.1s">Sản phẩm bán chạy</h4>
                    <p class="mb-0 wow fadeInUp" data-wow-delay="0.2s">Những sản phẩm được khách hàng lựa chọn nhiều nhất, chất lượng đảm bảo và giá tốt nhất.</p>
                </div>
                <div class="row g-4">
                    <?php for ($i=0 ; $i<6 ; $i++): ?>
                    <div class="col-md-6 col-lg-6 col-xl-4 wow fadeInUp" data-wow-delay="0.1s">
                        <div class="products-mini-item border">
                            <div class="row g-0">
                                <div class="col-5">
                                    <div class="products-mini-img border-end h-100">
                                        <img src="<?php echo _WEB_ROOT ?>/app/views/templates/client/img/<?= $dataProduct[$i]['URL'] ?>" class="img-fluid w-100 h-100" alt="Image">
                                        <div class="products-mini-icon rounded-circle bg-primary">
                                            <a href="<?php echo _WEB_ROOT ?>/cua-hang/chi-tiet-<?= $value['MaSanPham']  ?>.html"><i class="fa fa-eye fa-1x text-white"></i></a>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-7">
                                    <div class="products-mini-content p-3">
                                        <a href="#" class="d-block mb-2"><?= $dataProduct[$i]['TenDanhMuc'] ?></a>
                                        <a href="<?php echo _WEB_ROOT ?>/cua-hang/chi-tiet-<?= $value['MaSanPham']  ?>.html" class="d-block h4"><?= $dataProduct[$i]['TenSanPham'] ?></a>
                                        <del class="me-2 fs-5"><?= ($value['GiaKhuyenMai']==0)?'':number_format($value['GiaKhuyenMai'], 0, ',', '.') . ' ₫'  ?></del>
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
                    <?php endfor; ?>
                </div>
            </div>
        </div>
        <!-- Bestseller Products End -->
