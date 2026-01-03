<?php
// $userId=isLogin()['user_id'];
// $userDetail = getUserInfo($userId);

?>
<!-- Main Sidebar Container -->
  <aside class="main-sidebar sidebar-dark-primary elevation-4">
    <!-- Brand Logo -->
    <a href="<?php // echo _WEB_HOST_ROOT_ADMIN ?>" class="brand-link">
      
      <span class="brand-text font-weight-light text-uppercase">Radix Admin</span>
    </a>

    <!-- Sidebar -->
    <div class="sidebar">
      <!-- Sidebar user panel (optional) -->
      <div class="user-panel mt-3 pb-3 mb-3 d-flex">
        <div class="image">
          <img src="<?php echo _WEB_ROOT; ?>/app/views/templates/admin/assets/img/admin.jpg" class="img-circle elevation-2" alt="User Image">
        </div>
        <div class="info">
          <a href="<?php // echo _WEB_HOST_ROOT_ADMIN.'?module=users&action=profile' ?>" class="d-block"><?= Session::data('login_token')['name'] ?><?php // echo $userDetail['fullname'] ?></a>
        </div>
      </div>

      <!-- SidebarSearch Form -->
      <!-- <div class="form-inline">
        <div class="input-group" data-widget="sidebar-search">
          <input class="form-control form-control-sidebar" type="search" placeholder="Search" aria-label="Search">
          <div class="input-group-append">
            <button class="btn btn-sidebar">
              <i class="fas fa-search fa-fw"></i>
            </button>
          </div>
        </div>
      </div> -->

      <!-- Sidebar Menu -->
      <nav class="mt-2">
        <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="false">
          
        <!-- Trang tong quan-begin -->
          <li class="nav-item">
            <a href="<?php  echo _WEB_ROOT_ADMIN ?>" class="nav-link <?php echo $activeMenu == 'tongquan'?'active':false; ?> ">
              <i class="nav-icon fas fa-tachometer-alt"></i>
              <p>
                Tổng quan
              </p>
            </a>
          </li>
        <!-- Trang tong quan-end -->

        <!-- Trang quan san pham-begin -->
        <li class="nav-item has-treeview <?php  echo $activeMenu == 'sanpham'?'menu-open':false; ?> ">
            <a href="#" class="nav-link <?php echo $activeMenu == 'sanpham'?'active':false; ?>">
              <i class="nav-icon fas fa-box"></i>
              <p>
                Quản lý sản phẩm
                <i class="fas fa-angle-left right"></i>
              </p>
            </a>
            <ul class="nav nav-treeview">
              <li class="nav-item">
                <a href="<?php echo _WEB_ROOT_ADMIN.'/san-pham.html' ?>" class="nav-link">
                  <i class="far fa-circle nav-icon"></i>
                  <p>Danh sách</p>
                </a>
              </li>
              
              <li class="nav-item">
                <a href="<?php echo _WEB_ROOT_ADMIN.'/them-san-pham.html' ?>" class="nav-link">
                  <i class="far fa-circle nav-icon"></i>
                  <p>Thêm mới</p>
                </a>
              </li>
              <?php //endif; ?>
            </ul>
          </li>
        <!-- Trang quan san pham-end -->
        <?php // endif; ?>

          <!-- Trang quan ly danh muc-begin -->
        <li class="nav-item has-treeview <?php  echo $activeMenu == 'danhmuc'?'menu-open':false; ?> ">
            <a href="#" class="nav-link <?php  echo $activeMenu == 'danhmuc'?'active':false; ?>">
              <i class="nav-icon fas fa-list"></i>
              <p>
                Quản lý danh mục
                <i class="fas fa-angle-left right"></i>
              </p>
            </a>
            <ul class="nav nav-treeview">
              <li class="nav-item">
                <a href="<?php echo _WEB_ROOT_ADMIN.'/danh-muc.html' ?>" class="nav-link">
                  <i class="far fa-circle nav-icon"></i>
                  <p>Danh sách</p>
                </a>
              </li>
              
              <!-- <li class="nav-item">
                <a href="<?php //echo _WEB_HOST_ROOT_ADMIN.'?module=services&action=add'; ?>" class="nav-link">
                  <i class="far fa-circle nav-icon"></i>
                  <p>Thêm mới</p>
                </a>
              </li> -->
              <?php //endif; ?>
            </ul>
          </li>
        <!-- Trang quan ly danh muc-end -->


        <!-- Trang Quản lý nhân viên-begin -->
        <li class="nav-item has-treeview <?php  echo $activeMenu == 'staff'?'menu-open':false; ?> ">
            <a href="#" class="nav-link <?php  echo $activeMenu == 'staff'?'active':false; ?>">
              <i class="nav-icon fas fa-user-tie"></i>
              <p>
                Quản lý nhân viên
                <i class="fas fa-angle-left right"></i>
              </p>
            </a>
            <ul class="nav nav-treeview">
              <li class="nav-item">
                <a href="<?php echo _WEB_ROOT_ADMIN.'/nhan-vien.html' ?>" class="nav-link">
                  <i class="far fa-circle nav-icon"></i>
                  <p>Danh sách</p>
                </a>
              </li>
            
              <?php //endif; ?>
            </ul>
          </li>
        <!-- Trang quan ly nhan vien-end -->

        <!-- Trang Quản lý đánh giá-begin -->
        <li class="nav-item has-treeview <?php echo $activeMenu == 'comment'?'menu-open':false; ?> ">
            <a href="#" class="nav-link <?php echo $activeMenu == 'comment'?'active':false; ?>">
              <i class="nav-icon fas fa-star"></i>
              <p>
                Quản lý đánh giá
                <i class="fas fa-angle-left right"></i>
              </p>
            </a>
            <ul class="nav nav-treeview">
              <li class="nav-item">
                <a href="<?php echo _WEB_ROOT_ADMIN.'/danh-gia.html' ?>" class="nav-link">
                  <i class="far fa-circle nav-icon"></i>
                  <p>Danh sách</p>
                </a>
              </li>

              <?php //endif; ?>
            </ul>
          </li>
        <!-- Trang Quản lý đánh giá-end -->

        <!-- Trang quan Quản lý khách hàng-begin -->
        <li class="nav-item has-treeview <?php echo $activeMenu == 'customer'?'menu-open':false; ?> ">
            <a href="#" class="nav-link <?php echo $activeMenu == 'customer'?'active':false; ?>">
              <i class="nav-icon fas fa-users"></i>
              <p>
                Quản lý khách hàng
                <i class="fas fa-angle-left right"></i>
              </p>
            </a>
            <ul class="nav nav-treeview">
              <li class="nav-item">
                <a href="<?php echo _WEB_ROOT_ADMIN.'/khach-hang.html' ?>" class="nav-link">
                  <i class="far fa-circle nav-icon"></i>
                  <p>Danh sách</p>
                </a>
              </li>
              
              <?php //endif; ?>
            </ul>
          </li>
        <!-- Trang quan Quản lý khách hàng-end -->

          <!-- Trang quan Quản lý voucher-begin -->
        <li class="nav-item has-treeview <?php echo $activeMenu == 'voucher'?'menu-open':false; ?> ">
            <a href="<?= _WEB_ROOT_ADMIN ?>/ma-giam-gia.html" class="nav-link <?php echo $activeMenu == 'voucher'?'active':false; ?>">
              <i class="nav-icon fas fa-ticket-alt"></i>
              <p>
                Quản lý voucher
                <i class="fas fa-angle-left right"></i>
              </p>
            </a>
            <ul class="nav nav-treeview">
              <li class="nav-item">
                <a href="<?= _WEB_ROOT_ADMIN ?>/ma-giam-gia.html" class="nav-link">
                  <i class="far fa-circle nav-icon"></i>
                  <p>Danh sách</p>
                </a>
              </li>
              
              <li class="nav-item">
                <a href="<?php //echo _WEB_HOST_ROOT_ADMIN.'?module=services&action=add'; ?>" class="nav-link">
                  <i class="far fa-circle nav-icon"></i>
                  <p>Thêm mới</p>
                </a>
              </li>
              <?php //endif; ?>
            </ul>
          </li>
        <!-- Trang quan Quản lý vourcher-end -->


        <!-- Trang quan ly đơn hàng-begin -->
        <li class="nav-item has-treeview <?php echo $activeMenu == 'order'?'menu-open':false; ?> ">
            <a href="#" class="nav-link <?php echo $activeMenu == 'order'?'active':false; ?>">
              <i class="nav-icon fas fa-shopping-cart"></i>
              <p>
                Quản lý đơn hàng
                <i class="fas fa-angle-left right"></i>
              </p>
            </a>
            <ul class="nav nav-treeview">
              <li class="nav-item">
                <a href="<?php echo _WEB_ROOT_ADMIN.'/don-hang.html'; ?>" class="nav-link">
                  <i class="far fa-circle nav-icon"></i>
                  <p>Danh sách</p>
                </a>
              </li>
              <?php //endif; ?>
            </ul>
          </li>
        <!-- Trang quan don hang-end -->

        <!-- Trang quan lý doanh thu-begin -->
        <li class="nav-item has-treeview <?php echo $activeMenu == 'revenue'?'menu-open':false; ?> ">
            <a href="#" class="nav-link <?php echo $activeMenu == 'revenue'?'active':false; ?>">
              <i class="nav-icon fas fa-chart-line"></i>
              <p>
                Quản lý doanh thu
                <i class="fas fa-angle-left right"></i>
              </p>
            </a>
            <ul class="nav nav-treeview">
              <li class="nav-item">
                <a href="<?php echo _WEB_ROOT_ADMIN.'/doanh-thu.html'; ?>" class="nav-link">
                  <i class="far fa-circle nav-icon"></i>
                  <p>Doanh thu</p>
                </a>
              </li>
<!--               
              <li class="nav-item">
                <a href="<?php //echo _WEB_HOST_ROOT_ADMIN.'?module=services&action=add'; ?>" class="nav-link">
                  <i class="far fa-circle nav-icon"></i>
                  <p>Sản phẩm</p>
                </a>
              </li> -->
              <?php //endif; ?>
            </ul>
          </li>
        <!-- Trang ly doanh thu-end -->

        <!-- Trang quan lý doanh thu-begin -->
        <li class="nav-item has-treeview <?php echo $activeMenu == 'sale'?'menu-open':false; ?> ">
            <a href="#" class="nav-link <?php echo $activeMenu == 'sale'?'active':false; ?>">
              <i class="nav-icon fas fa-tags"></i>
              <p>
                Quản lý khuyến mãi
                <i class="fas fa-angle-left right"></i>
              </p>
            </a>
            <ul class="nav nav-treeview">
              <li class="nav-item">
                <a href="<?php // echo _WEB_HOST_ROOT_ADMIN.'?module=services'; ?>" class="nav-link">
                  <i class="far fa-circle nav-icon"></i>
                  <p>Danh sách</p>
                </a>
              </li>
              
              <li class="nav-item">
                <a href="<?php //echo _WEB_HOST_ROOT_ADMIN.'?module=services&action=add'; ?>" class="nav-link">
                  <i class="far fa-circle nav-icon"></i>
                  <p>Thêm mới</p>
                </a>
              </li>
              <?php //endif; ?>
            </ul>
          </li>
        <!-- Trang ly doanh thu-end -->
        </ul>
      </nav>
      <!-- /.sidebar-menu -->
    </div>
    <!-- /.sidebar -->
  </aside>

  <div class="content-wrapper">