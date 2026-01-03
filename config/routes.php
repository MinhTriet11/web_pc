<?php
$routes['default_controller'] = 'home';

/**
 * Đường dẫn ảo => Đường dẫn thật
 * 
 */
$routes['trang-chu.html'] = 'home';
$routes['cua-hang.html'] = 'shop/list_shop';
$routes['cua-hang/.+-(.+).html'] = 'shop/detail/$1';
$routes['ban-chay.html'] = 'bestseller';

//account client
$routes['tai-khoan.html'] = 'account';

$routes['lien-he.html'] = 'contact';
$routes['xu-ly-lien-he.html'] = 'contact/sendEmail';
$routes['gio-hang.html'] = 'cart';
$routes['thanh-toan.html'] = 'checkout';
$routes['cam-on.html'] = 'thanks';
$routes['tim-kiem.html?.+'] = 'shop/search';
$routes['theo-doi-don-hang.html'] = 'order';

//huy don
$routes['huy-don-(.+).html'] = 'order/cancelOrder/$1';

//xu ly thanh toan
$routes['xu-ly-check-out.html'] = 'checkout/handleCheckOut';

//xu ly gio hang
$routes['them-gio-hang-(.+).html'] = 'cart/handleCart/$1';
$routes['cap-nhat-san-pham-(.+).html'] = 'cart/update/$1';
$routes['xoa-san-pham-(.+).html'] = 'cart/delete/$1';

//login-client
$routes['dang-nhap.html'] = 'auth';
$routes['xu-ly-dang-nhap.html'] = 'auth/handleLogin';
$routes['dang-xuat.html'] = 'auth/logout';
$routes['dang-ky.html'] = 'auth/register';
$routes['xu-ly-dang-ky.html'] = 'auth/handleRegister';

//dashboard 
$routes['admin'] = 'admin/dashboard/dashboard';

//login
$routes['admin/xu-ly-dang-nhap.html'] = 'admin/auth/auth/handleLogin';
$routes['admin/dang-nhap.html'] = 'admin/auth/auth';
$routes['admin/dang-xuat.html'] = 'admin/auth/auth/logout';
$routes['admin/dang-ky.html'] = 'admin/auth/auth/register';
$routes['admin/xu-ly-dang-ky.html'] = 'admin/auth/auth/handleRegister';
$routes['admin/quen-mat-khau.html'] = 'admin/auth/auth/forgot';
$routes['admin/dat-lai-mat-khau.html'] = 'admin/auth/auth/reset';


//sanpham
$routes['admin/san-pham.html'] = 'admin/modules/product';
$routes['admin/them-san-pham.html'] = 'admin/modules/product/addProduct';
$routes['admin/cap-nhat-san-pham-(.+).html'] = 'admin/modules/product/updatePro/$1';
$routes['admin/xoa-san-pham-(.+).html'] = 'admin/modules/product/deletePro/$1';

//category
$routes['admin/danh-muc.html'] = 'admin/modules/category';
$routes['admin/cap-nhat-danh-muc-(.+).html'] = 'admin/modules/category/updateCate/$1';
$routes['admin/xoa-danh-muc-(.+).html'] = 'admin/modules/category/deleteCate/$1';
// $routes['admin/tim-danh-muc.html?.+'] = 'admin/modules/category/searchCate';

//customer
$routes['admin/khach-hang.html'] = 'admin/modules/customer';

//order
$routes['admin/don-hang.html'] = 'admin/modules/order';
$routes['admin/chi-tiet-don-hang-(.+).html'] = 'admin/modules/order/orderDetail/$1';
$routes['admin/cap-nhat-don-hang-(.+).html'] = 'admin/modules/order/updateStatus/$1';


//doanh thu
$routes['admin/doanh-thu.html'] = 'admin/modules/revenue';

//nhan vien
$routes['admin/nhan-vien.html'] = 'admin/modules/staff';
$routes['admin/xoa-nhan-vien.html'] = 'admin/modules/staff/deleteAdmin';

//comment
$routes['admin/danh-gia.html'] = 'admin/modules/comment';
$routes['admin/xoa-danh-gia.html'] = 'admin/modules/comment/deleteCmt';
//them-comment(clinet)
$routes['them-danh-gia.html'] = 'admin/modules/comment/addComment';

//voucher
$routes['admin/ma-giam-gia.html'] = 'admin/modules/voucher';


?>

