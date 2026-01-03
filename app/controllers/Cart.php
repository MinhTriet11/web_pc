<?php

use GuzzleHttp\Psr7\Header;

class Cart extends Controller
{

    public $data = [];
    public $cart_model;
    public $cartProduct = [];

    public function __construct()
    {
        if (!empty(Session::data('login_token_client'))) {
            $session = Session::data('login_token_client');
            $this->data['sub_content']['countCart'] = $this->countProCart(['MaKhachHang' => $session['client_id']]);
        } else {
            header("Location: " . _WEB_ROOT . "/dang-nhap.html");
        }
        $this->cart_model = $this->model('CartModel');
    }

    public function index()
    {
        $session = Session::data('login_token_client');
        $userId = $session['client_id'];
        $this->cartProduct = $this->cart_model->getAllCart(['MaKhachHang' => $userId]);

        foreach ($this->cartProduct as $value){
            if($value['SoLuong'] == 0){
                $this->cart_model->deleteDetailCart(['MaSanPham'=>$value['MaSanPham']]);
            }
        }

        $this->data['content'] = 'pages/cart';
        $this->data['sub_content']['page_title'] = 'Giỏ hàng';
        $this->render('layouts/client_layout', $this->data, $this->cartProduct);
    }

    public function handleCart($id)
    {
        
        if (!empty(Session::data('login_token_client'))) {
            $idProduct = $id;
            $session = Session::data('login_token_client');
            $userId = $session['client_id'];

            $request = new Request();

            if ($request->isGet()) {
                $body = $request->getFields();

                if ($this->getProductDetail(['MaSanPham' => $idProduct])['SoLuongTon']>$body['SoLuong']){
                    $SoLuong = $body['SoLuong'];
                }else{
                    $_SESSION['cart_danger'] = 'Vượt quá số lượng hàng tồn!';
                    Header('Location: ' ._WEB_ROOT.'/cua-hang/chi-tiet-'.$id.'.html');
                    exit;
                }
                
            }

            //check da co gio hang chua
            if (!empty($userId)) {
                $countCart = $this->cart_model->getCountCart(['MaKhachHang' => $userId]);
                if (!empty($countCart)) {
                    $query = $this->cart_model->getCart(['MaKhachHang' => $userId]);
                    if ($query) {
                        $maGioHang = $query['MaGioHang'];
                    }
                } else {
                    $query = $this->cart_model->add([
                        'MaKhachHang' => $userId,
                        'NgayTao' => date("Y-m-d H:i:s")
                    ]);
                    $maGioHang = $this->cart_model->lastInsertId();
                }
            }

            //check san pham da co trong gio hang chua
            $detailPro = $this->cart_model->getDetailCart(['MaSanPham' => $idProduct, 'MaGioHang' => $maGioHang]);


            //check hang ton (soluong+giohang)
            if($SoLuong + $detailPro['SoLuong'] > $this->getProductDetail(['MaSanPham' => $idProduct])['SoLuongTon']){
                    $_SESSION['cart_danger'] = 'Số lượng thêm và số lượng trong giỏ hàng vượt quá số lượng hàng tồn!';
                    Header('Location: ' ._WEB_ROOT.'/cua-hang/chi-tiet-'.$id.'.html');
                    exit;
            }

            if (!empty($detailPro)){
                
                $updateCart = $this->cart_model->updateDetailCart([
                    'MaSanPham' => $detailPro['MaSanPham'],
                    'SoLuong' => empty($SoLuong) ? $detailPro['SoLuong'] + 1 : $SoLuong + $detailPro['SoLuong']
                ]);

                if ($updateCart) {
                    $_SESSION['cart_success'] = 'Sản phẩm đã được cập nhật trong giỏ hàng!';
                    Header('Location: ' . $_SERVER['HTTP_REFERER']);
                }
            } else {
                $insertCart = $this->cart_model->addDetailCart([
                    'MaKhachHang' => $userId,
                    'MaSanPham' => $idProduct,
                    'SoLuong' => empty($SoLuong) ? 1 : $SoLuong,
                    'MaGioHang' => $maGioHang
                ]);

                if ($insertCart) {
                    $_SESSION['cart_success'] = 'Sản phẩm đã được cập nhật trong giỏ hàng!';
                    Header('Location: ' . $_SERVER['HTTP_REFERER']);
                }
            }
        } else {
            header("Location: " . _WEB_ROOT . "/dang-nhap.html");
        }
    }

    public function update($id)
    {
        $cartId = $id;
        
        if (!empty($cartId)) {
            $request = new Request();
            if ($request->isGet()){
                $body = $request->getFields();
                if ($this->getProductDetail(['MaSanPham' => $cartId])['SoLuongTon']>=$body['SoLuong']){
                    $SoLuong = $body['SoLuong'];
                }else{
                    $_SESSION['cart_danger'] = 'Vượt quá số lượng hàng tồn!';
                    Header('Location: ' . _WEB_ROOT . '/gio-hang.html');
                    exit;
                }
                if (!empty($body)) {
                    $query = $this->cart_model->updateDetailCart(['MaSanPham' => $cartId, 'SoLuong' => $SoLuong]);
                }
            }
        }
        Header('Location: ' . _WEB_ROOT . '/gio-hang.html');
    }

    public function delete($id)
    {
        $cartId = $id;

        if (!empty($cartId)) {
            $query = $this->cart_model->deleteDetailCart(['MaSanPham' => $cartId]);

            if ($query) {
                Header('Location: ' . _WEB_ROOT . '/gio-hang.html');
            }
        }
    }
}
