<?php 
require_once _DIR_ROOT.'/app/views/templates/client/layout/breadcrumb.php';
require_once _DIR_ROOT.'/app/views/templates/client/layout/searvices.php';
?>
<?php require_once _DIR_ROOT.'/app/views/templates/client/layout/offer.php'; 
?>

        <!-- Shop Page Start -->
        <div class="container-fluid shop py-5">
            <div class="container py-5">
                <div class="row g-4">
                    <div class="col-lg-3 wow fadeInUp" data-wow-delay="0.1s">
                        <div class="product-categories mb-4">
                            <h4>Danh mục sản phẩm</h4>
                            <ul class="list-unstyled">
                                <?php foreach ($cate as $value): ?>
                                <li>
                                    <div class="categories-item">
                                        <a href="<?= _WEB_ROOT ?>/cua-hang.html?cate_id=<?= $value['MaDanhMuc'] ?>" class="text-dark"><i class="fas fa-app/viewsle-alt text-secondary me-2"></i><?= $value['TenDanhMuc'] ?> </a>
                                        <span>(<?= $value['Tong'] ?>)</span>
                                    </div>
                                </li>
                                <?php endforeach; ?>
                            </ul>
                        </div>
                        <div class="price mb-4">
                            <h4 class="mb-2">Giá</h4>
                            <input type="range" class="form-range w-100" id="rangeInput" name="rangeInput" min="0" max="500" value="0" oninput="amount.value=rangeInput.value">
                            <output id="amount" name="amount" min-velue="0" max-value="500" for="rangeInput">0</output>
                            <div class=""></div>
                        </div>
                        <div class="product-color mb-3">
                            <h4>Chọn màu</h4>
                            <ul class="list-unstyled">
                                <li>
                                    <div class="product-color-item">
                                        <a href="#" class="text-dark"><i class="fas fa-app/viewsle-alt text-secondary me-2"></i> Vàng</a>
                                        
                                    </div>
                                </li>
                                <li>
                                    <div class="product-color-item">
                                        <a href="#" class="text-dark"><i class="fas fa-app/viewsle-alt text-secondary me-2"></i>  Xanh</a>
                                        
                                    </div>
                                </li>
                                <li>
                                    <div class="product-color-item">
                                        <a href="#" class="text-dark"><i class="fas fa-app/viewsle-alt text-secondary me-2"></i> Đỏ</a>
                                        
                                    </div>
                                </li>
                            </ul>
                        </div>
                        <!-- <div class="additional-product mb-4">
                            <h4>Additional Products</h4>
                            <div class="additional-product-item">
                                <input type="radio" class="me-2" id="Categories-1" name="Categories-1" value="Beverages">
                                <label for="Categories-1" class="text-dark"> Accessories</label>
                            </div>
                            <div class="additional-product-item">
                                <input type="radio" class="me-2" id="Categories-2" name="Categories-1" value="Beverages">
                                <label for="Categories-2" class="text-dark"> Electronics & Computer</label>
                            </div>
                            <div class="additional-product-item">
                                <input type="radio" class="me-2" id="Categories-3" name="Categories-1" value="Beverages">
                                <label for="Categories-3" class="text-dark"> Laptops & Desktops</label>
                            </div>
                            <div class="additional-product-item">
                                <input type="radio" class="me-2" id="Categories-4" name="Categories-1" value="Beverages">
                                <label for="Categories-4" class="text-dark"> Mobiles & Tablets</label>
                            </div>
                            <div class="additional-product-item">
                                <input type="radio" class="me-2" id="Categories-5" name="Categories-1" value="Beverages">
                                <label for="Categories-5" class="text-dark"> SmartPhone & Smart TV</label>
                            </div>
                        </div> -->
                        <a href="#">
                            <div class="position-relative">
                                <img src="<?= _WEB_ROOT ?>/app/views/templates/client/img/product-banner-2.jpg" class="img-fluid w-100 rounded" alt="Image">
                                <div class="text-center position-absolute d-flex flex-column align-items-center justify-content-center rounded p-4" style="width: 100%; height: 100%; top: 0; right: 0; background: rgba(242, 139, 0, 0.3);">
                                    <h5 class="display-6 text-primary">Giảm giá</h5>
                                    <h4 class="text-secondary">Giảm đến 50%</h4>
                                    <a href="#" class="btn btn-primary rounded-pill px-4">Mua ngay</a>
                                </div>
                            </div>
                        </a>
                        <div class="product-tags py-4">
                            <h4 class="mb-3">PRODUCT TAGS</h4>
                            <div class="product-tags-items bg-light rounded p-3">
                                <a href="#" class="border rounded py-1 px-2 mb-2">New</a>
                                <a href="#" class="border rounded py-1 px-2 mb-2">brand</a>
                                <a href="#" class="border rounded py-1 px-2 mb-2">black</a>
                                <a href="#" class="border rounded py-1 px-2 mb-2">white</a>
                                <a href="#" class="border rounded py-1 px-2 mb-2">tablats</a>
                                <a href="#" class="border rounded py-1 px-2 mb-2">phone</a>
                                <a href="#" class="border rounded py-1 px-2 mb-2">camera</a>
                                <a href="#" class="border rounded py-1 px-2 mb-2">drone</a>
                                <a href="#" class="border rounded py-1 px-2 mb-2">talevision</a>
                                <a href="#" class="border rounded py-1 px-2 mb-2">slaes</a>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-9 wow fadeInUp" data-wow-delay="0.1s">
                        <div class="rounded mb-4 position-relative">
                            <img src="<?= _WEB_ROOT ?>/app/views/templates/client/img/product-banner-3.jpg" class="img-fluid rounded w-100" style="height: 250px;" alt="Image">
                            <div class="position-absolute rounded d-flex flex-column align-items-center justify-content-center text-center" style="width: 100%; height: 250px; top: 0; left: 0; background: rgba(242, 139, 0, 0.3);">
                                <h4 class="display-5 text-primary">Giảm giá</h4>
                                <h3 class="display-4 text-white mb-4">Giảm đến 50%</h3>
                                <a href="#" class="btn btn-primary rounded-pill">Mua ngay</a>
                            </div>
                        </div>
                        <div class="row g-4">
                            <div class="col-xl-7">
                                <form action="" method="get">
                                <div class="input-group w-100 mx-auto d-flex">
                                    <input type="search" class="form-control p-3" name="key" placeholder="keywords" aria-describedby="search-icon-1">
                                    <button type="submit" id="search-icon-1" class="input-group-text p-3"><i class="fa fa-search"></i></button>
                                </div>
                                </form>
                            </div>
                            <div class="col-xl-3 text-end">
                                <div class="bg-light ps-3 py-3 rounded d-flex justify-content-between">
                                    <label for="electronics">Sort By:</label>
                                    <select id="electronics" name="electronicslist" class="border-0 form-select-sm bg-light me-3" form="electronicsform">
                                        <option value="volvo">Default Sorting</option>
                                        <option value="volv">Nothing</option>
                                        <option value="sab">Popularity</option>
                                        <option value="saab">Newness</option>
                                        <option value="opel">Average Rating</option>
                                        <option value="audio">Low to high</option>
                                        <option value="audi">High to low</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-lg-4 col-xl-2">
                                <ul class="nav nav-pills d-inline-flex text-center py-2 px-2 rounded bg-light mb-4">
                                    <li class="nav-item me-4">
                                        <a class="bg-light" data-bs-toggle="pill" href="#tab-5">
                                            <i class="fas fa-th fa-3x text-primary"></i>
                                        </a>
                                    </li>
                                    <li class="nav-item">
                                        <a class="bg-light" data-bs-toggle="pill" href="#tab-6">
                                            <i class="fas fa-bars fa-3x text-primary"></i>
                                        </a>
                                    </li>
                                </ul>
                            </div>
                        </div>

                        <div class="tab-content">
                            <div id="tab-5" class="tab-pane fade show p-0 active ">
                                <div class="row g-4 product">
                                    <?php
                                    if (!empty($dataProduct)):
                                    foreach ($dataProduct as $value):
                                     ?>
                                    <div class="col-lg-4">
                                        <div class="product-item rounded wow fadeInUp" data-wow-delay="0.1s">
                                            <div class="product-item-inner border rounded">
                                                <div class="product-item-inner-item">
                                                    <img src="<?= _WEB_ROOT ?>/app/views/templates/client/img/<?= $value['URL'] ?>" class="img-fluid w-100 rounded-top" alt="">
                                                    <div class="product-new">Mới</div>
                                                    <div class="product-details">
                                                        <a href="<?php echo _WEB_ROOT ?>/cua-hang/chi-tiet-<?= $value['MaSanPham'] ?>.html"><i class="fa fa-eye fa-1x"></i></a>
                                                    </div>
                                                </div>
                                                <div class="text-center rounded-bottom p-4">
                                                    <a href="<?php echo _WEB_ROOT ?>/them-gio-hang-<?= $value['MaSanPham'] ?>.html" class="d-block mb-2"><?= $value['TenDanhMuc'] ?></a>
                                                    <a href="<?php echo _WEB_ROOT ?>/cua-hang/chi-tiet-<?= $value['MaSanPham'] ?>.html" class="d-block h4"><?= $value['TenSanPham'] ?></a>
                                                    <del class="me-2 fs-5"><?= ($value['GiaKhuyenMai']==0)?'':number_format($value['GiaKhuyenMai'], 0, ',', '.') . ' ₫'  ?></del>
                                                    <span class="text-primary fs-5"><?= number_format($value['Gia'], 0, ',', '.') . ' ₫'  ?></span>
                                                </div>
                                            </div>
                                            <div class="product-item-add border border-top-0 rounded-bottom  text-center p-4 pt-0">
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
                                    <?php endforeach; 
                                    else:
                                    ?>
                                    <div class="alert alert-danger text-center" role="alert"><span>Không có sản phẩm</span></div>
                                    <?php 
                                    endif;
                                    echo $pagination->createLinks('client') ?>
                                </div>
                            </div>
                            <!-- <div id="tab-6" class="products tab-pane fade show p-0 ">
                                <div class="row g-4 products-mini">
                                    <div class="col-lg-6">
                                        <div class="products-mini-item border">
                                            <div class="row g-0">
                                                <div class="col-5">
                                                    <div class="products-mini-img border-end h-100">
                                                        <img src="http://localhost/web_t2/app/views/templates/client/img/product-3.png" class="img-fluid w-100 h-100" alt="Image">
                                                        <div class="products-mini-icon rounded-circle bg-primary">
                                                            <a href="#"><i class="fa fa-eye fa-1x text-white"></i></a>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-7">
                                                    <div class="products-mini-content p-3">
                                                        <a href="#" class="d-block mb-2">SmartPhone</a>
                                                        <a href="#" class="d-block h4">App/viewsle iPad Mini <br> G2356</a>
                                                        <del class="me-2 fs-5">$1,250.00</del>
                                                        <span class="text-primary fs-5">$1,050.00</span>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="products-mini-add border p-3">
                                                <a href="#" class="btn btn-primary border-secondary rounded-pill py-2 px-4"><i class="fas fa-shopping-cart me-2"></i> Thêm vào giỏ hàng</a>
                                                <div class="d-flex">
                                                    <a href="#" class="text-primary d-flex align-items-center justify-content-center me-3"><span class="rounded-circle btn-sm-square border"><i class="fas fa-random"></i></i></a>
                                                    <a href="#" class="text-primary d-flex align-items-center justify-content-center me-0"><span class="rounded-circle btn-sm-square border"><i class="fas fa-heart"></i></a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-12 wow fadeInUp" data-wow-delay="0.1s">
                                        <div class="pagination d-flex justify-content-center mt-5">
                                            <a href="#" class="rounded">&laquo;</a>
                                            <a href="#" class="active rounded">1</a>
                                            <a href="#" class="rounded">2</a>
                                            <a href="#" class="rounded">3</a>
                                            <a href="#" class="rounded">4</a>
                                            <a href="#" class="rounded">5</a>
                                            <a href="#" class="rounded">6</a>
                                            <a href="#" class="rounded">&raquo;</a>
                                        </div>
                                    </div>
                                </div>
                            </div> -->
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- Shop Page End -->

<?php 

require_once _DIR_ROOT.'/app/views/templates/client/layout/baner.php';

?>