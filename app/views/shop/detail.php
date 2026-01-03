<?php 

require_once _DIR_ROOT.'/app/views/templates/client/layout/breadcrumb.php';

?>

<!-- Single Products Start -->
        <div class="container-fluid shop py-5">
            <div class="container py-5">
                <div class="row g-4">
                    <div class="col-lg-5 col-xl-3 wow fadeInUp" data-wow-delay="0.1s">
                        <div class="input-group w-100 mx-auto d-flex mb-4">
                            <input type="search" class="form-control p-3" placeholder="keywords" aria-describedby="search-icon-1">
                            <span id="search-icon-1" class="input-group-text p-3"><i class="fa fa-search"></i></span>
                        </div>
                        <div class="product-categories mb-4">
                            <h4>Danh Mục Sản Phẩm</h4>
                            <ul class="list-unstyled">
                                <?php 
                                if (!empty($dataProduct)):
                                    $categotyArr = $dataProduct['detail']['category'];
                                    foreach ($categotyArr as $value):
                                ?>
                                <li>
                                    <div class="categories-item">
                                        <a href="#" class="text-dark"><i class="fas fa-stream text-secondary me-2"></i> <?= $value['TenDanhMuc'] ?></a>
                                        <span>(<?= $value['Tong'] ?>)</span>
                                    </div>
                                </li>
                                <?php 
                                    endforeach;
                                endif;
                                ?>
                            </ul>
                        </div>
                    
                        
                        <a href="#">
                            <div class="position-relative">
                                <img src="<?= _WEB_ROOT ?>/app/views/templates/client/img/product-banner-2.jpg" class="img-fluid w-100 rounded" alt="Image">
                                <div class="text-center position-absolute d-flex flex-column align-items-center justify-content-center rounded p-4" style="width: 100%; height: 100%; top: 0; right: 0; background: rgba(242, 139, 0, 0.3);">
                                    <h5 class="display-6 text-primary">GIẢM GIÁ</h5>
                                    <h4 class="text-secondary">Giảm đến 50%</h4>
                                    <a href="<?= _WEB_ROOT ?>/cua-hang.html" class="btn btn-primary rounded-pill px-4">Mua ngay</a>
                                </div>
                            </div>
                        </a>
                        <div class="product-tags my-4">
                            <h4 class="mb-3">Thẻ sản phẩm</h4>
                            <div class="product-tags-items bg-light rounded p-3">
                                <a href="#" class="border rounded py-1 px-2 mb-2">Mới</a>
                                <a href="#" class="border rounded py-1 px-2 mb-2">Thương hiệu</a>
                                <a href="#" class="border rounded py-1 px-2 mb-2">Đen</a>
                                <a href="#" class="border rounded py-1 px-2 mb-2">Trắng</a>
                                <a href="#" class="border rounded py-1 px-2 mb-2">Máy tính bảng</a>
                                <a href="#" class="border rounded py-1 px-2 mb-2">Điện thoại</a>
                                <a href="#" class="border rounded py-1 px-2 mb-2">Máy ảnh</a>
                                <a href="#" class="border rounded py-1 px-2 mb-2">Flycam</a>
                                <a href="#" class="border rounded py-1 px-2 mb-2">Tivi</a>
                                <a href="#" class="border rounded py-1 px-2 mb-2">Khuyến mãi</a>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-7 col-xl-9 wow fadeInUp" data-wow-delay="0.1s">
                        <?php 
                            $dataDetail = $dataProduct['detail']['product_detail'];
                            foreach ($dataDetail as $key=>$value):
                        ?>
                        <div class="row g-4 single-product">
                            <div class="col-xl-6">
                                <div class="single-carousel owl-carousel">
                                    <div class="single-item" data-dot="<img class='img-fluid' src='<?= _WEB_ROOT ?>/app/views/templates/client/img/<?= $value['URL'] ?>' alt=''>">
                                        <div class="single-inner bg-light rounded">
                                            <img src="<?= _WEB_ROOT ?>/app/views/templates/client/img/<?= $value['URL'] ?>" class="img-fluid rounded" alt="Image">
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-xl-6">
                                <h4 class="fw-bold mb-3"><?= $value['TenSanPham'] ?></h4>
                                <p class="mb-3">Danh mục: <?= $value['TenDanhMuc'] ?></p>
                                <h5 class="fw-bold mb-3"><?= number_format($value['Gia'], 0, ',', '.') . ' ₫'  ?></h5>
                                <div class="d-flex mb-4">
                                    <i class="fa fa-star text-secondary"></i>
                                    <i class="fa fa-star text-secondary"></i>
                                    <i class="fa fa-star text-secondary"></i>
                                    <i class="fa fa-star text-secondary"></i>
                                    <i class="fa fa-star"></i>
                                </div>
                                <div class="mb-3">
                                    <div class="btn btn-primary d-inline-block rounded text-white py-1 px-4 me-2"><i class="fab fa-facebook-f me-1"></i> Chia sẻ</div>
                                    <div class="btn btn-secondary d-inline-block rounded text-white py-1 px-4 ms-2"><i class="fab fa-twitter ms-1"></i> Chia sẻ</div>
                                </div>
                                <div class="d-flex flex-column mb-3">
                                    <small>Sản xuất: V/N</small>
                                    <small>Có sẵn: <strong class="text-primary"><?= $value['SoLuongTon'] ?></strong></small>
                                </div>
                                <p class="mb-4">Sản phẩm chất lượng cao, thiết kế hiện đại, phù hợp với nhu cầu sử dụng hàng ngày của bạn.</p>
                                <p class="mb-4">Sản phẩm được bảo hành chính hãng, hỗ trợ đổi trả trong 30 ngày nếu có lỗi từ nhà sản xuất.</p>
                                <form action="<?php echo _WEB_ROOT ?>/them-gio-hang-<?= $value['MaSanPham'] ?>.html" method="get">
                                    <div class="input-group quantity mb-5" style="width: 100px;">
                                    <div class="input-group-btn">
                                        <button type="button" class="btn btn-sm btn-minus rounded-circle bg-light border" >
                                            <i class="fa fa-minus"></i>
                                        </button>
                                    </div>
                                    <input type="text" name="SoLuong" class="form-control form-control-sm text-center border-0" value="1">
                                    <div class="input-group-btn">
                                        <button type="button" class="btn btn-sm btn-plus rounded-circle bg-light border">
                                            <i class="fa fa-plus"></i>
                                        </button>
                                    </div>
                                </div>

                                <button type="submit" class="btn btn-primary border border-secondary rounded-pill px-4 py-2 mb-4 text-primary"><i class="fa fa-shopping-bag me-2 text-white"></i> Thêm vào giỏ hàng</button>
                                </form>
                                
                            </div>
                            <div class="col-lg-12">
                                <nav>
                                    <div class="nav nav-tabs mb-3">
                                        <button class="nav-link active border-white border-bottom-0" type="button" role="tab"
                                            id="nav-about-tab" data-bs-toggle="tab" data-bs-target="#nav-about"
                                            aria-controls="nav-about" aria-selected="true">Mô tả</button>
                                        <button class="nav-link border-white border-bottom-0" type="button" role="tab"
                                            id="nav-mission-tab" data-bs-toggle="tab" data-bs-target="#nav-mission"
                                            aria-controls="nav-mission" aria-selected="false">Đánh giá</button>
                                    </div>
                                </nav>
                                <div class="tab-content mb-5">
                                    <div class="tab-pane active" id="nav-about" role="tabpanel" aria-labelledby="nav-about-tab">
                                        <p>Sản phẩm mới <b class="fw-bold">HPB12 / A12 battery</b> có dung lượng 2000mAh, dùng cho các dòng máy Black and Decker / FireStorm 12V, cho phép sử dụng nhiều thiết bị với cùng một pin. HPB12 tương thích với các mẫu máy sau:</p>
                                        <b class="fw-bold">Máy khoan & vặn vít Black & Decker:</b>
                                        <p class="small">BD12PSK, BDG1200K, BDGL12K, BDID1202, CD1200SK, CD12SFK, CDC1200K, CDC120AK, CDC120ASB, CP122K, CP122KB, CP12K, CP12KB, EPC12, EPC126, EPC126BK, EPC12CA, EPC12CABK, HP122K, HP122KD, HP126F2B, HP126F2K, HP126F3B, HP126F3K, HP126FBH, HP126FSC, HP126FSH, HP126K, HP128F3B, HP12K, HP12KD, HPD1200, HPD1202, HPD1202KF, HPD12K-2, PS122K, PS122KB, PS12HAK, SS12, SX3000, SX3500, XD1200, XD1200K, XTC121</p>
                                        <b class="fw-bold">Máy siết bu lông Black & Decker:</b>
                                        <p class="small">SX5000, XTC12IK, XTC12IKH</p>
                                        <b class="fw-bold">Dụng cụ đa năng Black & Decker:</b>
                                        <p class="small">KC2000FK</p>
                                        <b class="fw-bold">Máy bắn đinh Black & Decker:</b>
                                        <p class="small">BDBN1202</p>
                                        <b class="fw-bold">Máy vặn vít Black & Decker:</b>
                                        <p class="small">HP9019K</p>
                                        <b class="fw-bold mb-0">Thay thế tốt nhất cho các mã pin Black and Decker OEM sau:</b>
                                        <p class="small">HPB12, A12, A12EX, A12-XJ, A1712, B-8315, BD1204L, BD-1204L, BPT1047, FS120B, FS120BX, FSB12.</p>
                                    </div>
                                    <div class="tab-pane" id="nav-mission" role="tabpanel" aria-labelledby="nav-mission-tab">
                                        <?php 
                                            if (!empty($allCmt)):
                                                foreach($allCmt as $value):
                                                    if($value['status']==1):
                                        ?>
                                        <div class="d-flex" >
                                            <img src="<?= _WEB_ROOT ?>/app/views/templates/client/img/avatar.jpg" class="img-fluid rounded-circle p-3" style="width: 100px; height: 100px;" alt="">
                                            <div class="">
                                                <p class="mb-2" style="font-size: 14px;"><?= date('d/m/Y', strtotime($value['NgayTao'])) ?></p>
                                                <div class="d-flex justify-content-between align-items-center">
                                                    <h5 class=""><?= $value['HoTen'] ?></h5>
                                                    <div class="d-flex mb-3">
                                                        <?php for ($i=1; $i <= 5; $i++) { 
                                                            if($i<=$value['SoSao']){
                                                                echo '<i class="fa fa-star text-secondary"></i>';
                                                            }else{
                                                                echo '<i class="fa fa-star"></i>';
                                                            }
                                                        } ?>
                                                    </div>
                                                </div>
                                                <span><?= $value['BinhLuan'] ?></span>
                                            </div>
                                        </div>
                                        <?php         
                                                    endif;
                                                endforeach;
                                            else:
                                        ?>
                                        <h3>Không có đánh giá</h3>

                                        <?php 
                                        endif;
                                        ?>
                                        <?php  echo $pagination->createLinks('client');?>
                                    </div>
                                    <div class="tab-pane" id="nav-vision" role="tabpanel">
                                        <p class="text-dark">Tempor erat elitr rebum at clita. Diam dolor diam ipsum et tempor sit. Aliqu diam
                                            amet diam et eos labore. 3</p>
                                        <p class="mb-0">Diam dolor diam ipsum et tempor sit. Aliqu diam amet diam et eos labore.
                                            Clita erat ipsum et lorem et sit</p>
                                    </div>
                                </div>
                            </div>
                            <!-- <form action="#">
                                <h4 class="mb-5 fw-bold">Leave a Reply</h4>
                                <div class="row g-4">
                                    <div class="col-lg-6">
                                        <div class="border-bottom rounded">
                                            <input type="text" class="form-control border-0 me-4" placeholder="Họ tên *">
                                        </div>
                                    </div>
                                    <div class="col-lg-6">
                                        <div class="border-bottom rounded">
                                            <input type="email" class="form-control border-0" placeholder="Email *">
                                        </div>
                                    </div>
                                    <div class="col-lg-12">
                                        <div class="border-bottom rounded my-4">
                                            <textarea name="" id="" class="form-control border-0" cols="30" rows="8" placeholder="Đánh giá của bạn *" spellcheck="false"></textarea>
                                        </div>
                                    </div>
                                    <div class="col-lg-12">
                                        <div class="d-flex justify-content-between py-3 mb-5">
                                            <div class="d-flex align-items-center">
                                                <p class="mb-0 me-3">Đánh giá:</p>
                                                <div class="d-flex align-items-center" style="font-size: 12px;">
                                                    <i class="fa fa-star text-muted"></i>
                                                    <i class="fa fa-star"></i>
                                                    <i class="fa fa-star"></i>
                                                    <i class="fa fa-star"></i>
                                                    <i class="fa fa-star"></i>
                                                </div>
                                            </div>
                                            <a href="#" class="btn btn-primary border border-secondary text-primary rounded-pill px-4 py-3"> Gửi đánh giá</a>
                                        </div>
                                    </div>
                                </div>
                            </form> -->
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
        <!-- Single Products End -->

        <!-- Related Product Start -->
        <div class="container-fluid related-product">
            <div class="container">
                <div class="mx-auto text-center pb-5" style="max-width: 700px;">
                    <h4 class="text-primary mb-4 border-bottom border-primary border-2 d-inline-block p-2 title-border-radius wow fadeInUp" data-wow-delay="0.1s">Sản phẩm liên quan</h4>
                    <p class="wow fadeInUp" data-wow-delay="0.2s">Những sản phẩm liên quan bạn có thể quan tâm, chất lượng đảm bảo và giá tốt nhất.</p>
                </div>
                <div class="related-carousel owl-carousel pt-4">
                    <?php 
                        if (!empty($dataProduct)):
                            $Product = $dataProduct['all']['products'];
                            $count = 0;
                            foreach ($Product as $value):
                            $count++;
                    ?>
                    <div class="related-item rounded">
                        <div class="related-item-inner border rounded">
                            <div class="related-item-inner-item">
                                <img src="<?= _WEB_ROOT ?>/app/views/templates/client/img/<?= $value['URL'] ?>" class="img-fluid w-100 rounded-top" alt="">
                                <div class="related-new">Mới</div>
                                <div class="related-details">
                                    <a href="<?php echo _WEB_ROOT ?>/cua-hang/chi-tiet-<?= $value['MaSanPham'] ?>.html"><i class="fa fa-eye fa-1x"></i></a>
                                </div>
                            </div>
                            <div class="text-center rounded-bottom p-4">
                                <a href="#" class="d-block mb-2"><?= $value['TenDanhMuc'] ?></a>
                                <a href="<?php echo _WEB_ROOT ?>/cua-hang/chi-tiet-<?= $value['MaSanPham'] ?>.html" class="d-block h4"><?= $value['TenSanPham'] ?></a>
                                <del class="me-2 fs-5"><?= ($value['GiaKhuyenMai']==0)?'':number_format($value['GiaKhuyenMai'], 0, ',', '.') . ' ₫'  ?></del>
                                <span class="text-primary fs-5"><?= number_format($value['Gia'],0,',', '.'). ' ₫' ?></span>
                            </div>
                        </div>
                        <div class="related-item-add border border-top-0 rounded-bottom  text-center p-4 pt-0">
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
                    <?php 
                    if ($count == 5){
                        break;
                    }
                    endforeach; endif; ?>
                </div>
            </div>
        </div>
        <!-- Related Product End -->

