<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="utf-8">
    <title><?php echo (!empty($page_title) ? $page_title : 'Trang chủ'); ?></title>
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <meta content="" name="keywords">
    <meta content="" name="description">

    <!-- Google Web Fonts -->
  	<link rel="icon" type="image/png" href="<?php echo _WEB_ROOT; ?>/app/views/templates/client/img/logo.jpeg"/>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Open+Sans:wght@400;500;600;700&family=Roboto:wght@400;500;700&display=swap"
        rel="stylesheet">

    <!-- Icon Font Stylesheet -->
    <link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.15.4/css/all.css" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.4.1/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">


    <!-- Libraries Stylesheet -->
    <link href="<?php echo _WEB_ROOT ?>/app/views/templates/lib/animate/animate.min.css" rel="stylesheet">
    <link href="<?php echo _WEB_ROOT ?>/app/views/templates/client/lib/owlcarousel/assets/owl.carousel.min.css"
        rel="stylesheet">

    <!-- Customized Bootstrap Stylesheet -->
    <link href="<?php echo _WEB_ROOT ?>/app/views/templates/client/css/bootstrap.min.css" rel="stylesheet">

    <!-- Template Stylesheet -->
    <link href="<?php echo _WEB_ROOT ?>/app/views/templates/client/css/style.css?ver=<?= rand() ?>" rel="stylesheet">
</head>

<body>


    <!-- Spinner Start -->
    <div id="spinner"
        class="show bg-white position-fixed translate-middle w-100 vh-100 top-50 start-50 d-flex align-items-center justify-content-center">
        <div class="spinner-border text-primary" style="width: 3rem; height: 3rem;" role="status">
            <span class="sr-only">Đang tải...</span>
        </div>
    </div>
    <!-- Spinner End -->

    <!-- Topbar Start -->
    <div class="container-fluid px-5 d-none border-bottom d-lg-block">
        <div class="row gx-0 align-items-center">
            <div class="col-lg-4 text-center text-lg-start mb-lg-0">
                <div class="d-inline-flex align-items-center" style="height: 45px;">
                    <a href="#" class="text-muted me-2"> Trợ giúp</a><small> / </small>
                    <a href="#" class="text-muted mx-2"> Hỗ trợ</a><small> / </small>
                    <a href="#" class="text-muted ms-2"> Liên hệ</a>
                </div>
            </div>
            <div class="col-lg-4 text-center d-flex align-items-center justify-content-center">
                <small class="text-dark">Gọi cho chúng tôi:</small>
                <a href="#" class="text-muted">0999996789</a>
            </div>

            <div class="col-lg-4 text-center text-lg-end">
                <div class="d-inline-flex align-items-center" style="height: 45px;">
                    <div class="dropdown">
                        <a href="#" class="dropdown-toggle text-muted me-2" data-bs-toggle="dropdown"><small>
                                VND</small></a>
                        <div class="dropdown-menu rounded">
                            <a href="#" class="dropdown-item"> Euro</a>
                            <a href="#" class="dropdown-item"> Đô la</a>
                        </div>
                    </div>
                    <div class="dropdown">
                        <a href="#" class="dropdown-toggle text-muted mx-2" data-bs-toggle="dropdown"><small> Tiếng
                                Việt</small></a>
                        <div class="dropdown-menu rounded">
                            <a href="#" class="dropdown-item"> Tiếng Việt</a>
                            <a href="#" class="dropdown-item"> English</a>
                            <a href="#" class="dropdown-item"> Español</a>
                            <a href="#" class="dropdown-item"> Italiano</a>
                        </div>
                    </div>
                    <div class="dropdown">
                        <a href="#" class="dropdown-toggle text-muted ms-2" data-bs-toggle="dropdown"><small><i
                                    class="fa fa-home me-2"></i> Bảng điều khiển</small></a>
                        <div class="dropdown-menu rounded">
                            <?php
                            $request = new Request();
                            if (!($request->isLogin('login_token_client'))) {
                            ?>
                                <a href="<?= _WEB_ROOT ?>/dang-nhap.html" class="dropdown-item"> Đăng nhập</a>
                            <?php
                            } else {
                            ?>
                                <a href="<?= _WEB_ROOT ?>/gio-hang.html" class="dropdown-item"> Giỏ hàng</a>
                                <a href="<?= _WEB_ROOT ?>/tai-khoan.html" class="dropdown-item"> Tài khoản của tôi</a>
                                <a href="<?= _WEB_ROOT ?>/dang-xuat.html" class="dropdown-item"> Đăng xuất</a>
                            <?php
                            }
                            ?>

                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="container-fluid px-5 py-4 d-none d-lg-block">
        <div class="row gx-0 align-items-center text-center">
            <div class="col-md-4 col-lg-3 text-center text-lg-start">
                <div class="d-inline-flex align-items-center">
                    <a href="<?= _WEB_ROOT ?>" class="navbar-brand p-0">
                        <h1 class="display-5 text-primary m-0"><i
                                class="fas fa-shopping-bag text-secondary me-2"></i>DT-Zone</h1>
                        <!-- <img src="img/logo.png" alt="Logo"> -->
                    </a>
                </div>
            </div>
            <div class="col-md-4 col-lg-6 text-center">
                <form action="<?= _WEB_ROOT ?>/cua-hang.html" method="get">
                <div class="position-relative ps-4">
                    <div class="d-flex border rounded-pill">
                        <input class="form-control border-0 rounded-pill w-100 py-3" name="key" type="text"
                            data-bs-target="#dropdownToggle123" placeholder="Bạn muốn tìm gì?">
                        <select name="cate_id" class="form-select text-dark border-0 border-start rounded-0 p-3" style="width: 200px;">
                            <option value="0">Danh mục</option>
                            <?php
                            foreach ($cate as $value):
                            ?>
                                <option value="<?= $value['MaDanhMuc'] ?>"><?= $value['TenDanhMuc'] ?></option>
                            <?php
                            endforeach;
                            ?>
                        </select>
                        <button type="submit" class="btn btn-primary rounded-pill py-3 px-5" style="border: 0;"><i class="fas fa-search"></i></button>
                    </div>
                </div>
            </form>
            </div>
            <div class="col-md-4 col-lg-3 text-center text-lg-end">
                <div class="d-inline-flex align-items-center">
                    <a href="#" class="text-muted d-flex align-items-center justify-content-center me-3"><span
                            class="rounded-circle btn-md-square border"><i class="fas fa-random"></i></span></a>
                    <a href="<?= _WEB_ROOT ?>/theo-doi-don-hang.html" class="text-muted d-flex align-items-center justify-content-center me-3"><span
                            class="rounded-circle btn-md-square border"><i class="fas fa-truck"></i></span></a>
                    <a href="<?= _WEB_ROOT ?>/gio-hang.html" class="text-muted d-flex align-items-center justify-content-center position-relative">
            <span class="rounded-circle btn-md-square border">
                <i class="fas fa-shopping-cart"></i>
            </span>
            <!-- Badge hiển thị số lượng -->
             <?= (!empty($countCart))?'<span class="badge bg-danger rounded-circle position-absolute top-15 bottom-3 start-100 translate-middle p-1 px-2">
                '.$countCart.'
            </span>':''; ?>
        </a>
                         
                </div>
            </div>
        </div>
    </div>
    <!-- Topbar End -->

    <!-- Navbar & Hero Start -->
    <div class="container-fluid nav-bar p-0">
        <div class="row gx-0 bg-primary px-5 align-items-center">
            <div class="col-lg-3 d-none d-lg-block">
                <nav class="navbar navbar-light position-relative" style="width: 250px;">
                    <button class="navbar-toggler border-0 fs-4 w-100 px-0 text-start" type="button"
                        data-bs-toggle="collapse" data-bs-target="#allCat">
                        <h4 class="m-0"><i class="fa fa-bars me-2"></i>Danh mục</h4>
                    </button>
                    <div class="collapse navbar-collapse rounded-bottom" id="allCat">
                        <div class="navbar-nav ms-auto py-0">
                            <ul class="list-unstyled categories-bars">
                                <?php
                                foreach ($cate as $item):
                                ?>
                                    <li>
                                    <div class="categories-bars-item">
                                        <a href="<?= _WEB_ROOT ?>/cua-hang.html?cate_id=<?= $item['MaDanhMuc'] ?>"><?= $item['TenDanhMuc'] ?></a>
                                        <span>(<?= $item['Tong'] ?>)</span>
                                    </div>
                                    </li>
                                <?php
                                endforeach;
                                ?>
                            </ul>
                        </div>
                    </div>
                </nav>
            </div>
            <?php
            ?>
            <div class="col-12 col-lg-9">
                <nav class="navbar navbar-expand-lg navbar-light bg-primary ">
                    <a href="" class="navbar-brand d-block d-lg-none">
                        <h1 class="display-5 text-secondary m-0"><i
                                class="fas fa-shopping-bag text-white me-2"></i>Electro</h1>
                        <!-- <img src="img/logo.png" alt="Logo"> -->
                    </a>
                    <button class="navbar-toggler ms-auto" type="button" data-bs-toggle="collapse"
                        data-bs-target="#navbarCollapse">
                        <span class="fa fa-bars fa-1x"></span>
                    </button>
                    <div class="collapse navbar-collapse" id="navbarCollapse">
                        <div class="navbar-nav ms-auto py-0">
                            <a href="<?= _WEB_ROOT ?>/trang-chu.html" class="nav-item nav-link <?= (!empty($nav) && $nav == 'trangchu') ? 'active' : '' ?>">Trang chủ</a>
                            <a href="<?= _WEB_ROOT ?>/cua-hang.html" class="nav-item nav-link <?= (!empty($nav) && $nav == 'cuahang') ? 'active' : '' ?>">Cửa hàng</a>
                            <a href="<?= _WEB_ROOT ?>/ban-chay.html" class="nav-item nav-link <?= (!empty($nav) && $nav == 'bestseller') ? 'active' : '' ?>">Bán chạy</a>

                            <a href="<?= _WEB_ROOT ?>/lien-he.html" class="nav-item nav-link me-2 <?= (!empty($nav) && $nav == 'lienhe') ? 'active' : '' ?>">Liên hệ</a>
                            <div class="nav-item dropdown d-block d-lg-none mb-3">
                                <a href="#" class="nav-link dropdown-toggle" data-bs-toggle="dropdown">Danh mục</a>
                                <div class="dropdown-menu m-0">
                                    <ul class="list-unstyled categories-bars">
                                        <li>
                                            <div class="categories-bars-item">
                                                <a href="#">Phụ kiện máy tính</a>
                                                <span>(3)</span>
                                            </div>
                                        </li>
                                        <li>
                                            <div class="categories-bars-item">
                                                <a href="#">Máy tính bàn</a>
                                                <span>(5)</span>
                                            </div>
                                        </li>
                                        <li>
                                            <div class="categories-bars-item">
                                                <a href="#">Laptop</a>
                                                <span>(2)</span>
                                            </div>
                                        </li>
                                        <li>
                                            <div class="categories-bars-item">
                                                <a href="#">PC sẵn cấu hình</a>
                                                <span>(8)</span>
                                            </div>
                                        </li>

                                    </ul>
                                </div>
                            </div>
                        </div>
                        <a href="" class="btn btn-secondary rounded-pill py-2 px-4 px-lg-3 mb-3 mb-md-3 mb-lg-0"><i
                                class="fa fa-mobile-alt me-2"></i> +0123 456 7890</a>
                    </div>
                </nav>
            </div>
        </div>
    </div>
    <!-- Navbar & Hero End -->