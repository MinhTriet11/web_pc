<?php

use GuzzleHttp\Psr7\Header;

class Checkout extends Controller{

    public $data = [];
    public $CheckPro = [];
    public $check_model;
    public $cart_model;
    public $cus_model;

    public function __construct()
    {
        if (!empty(Session::data('login_token_client'))){
            $session = Session::data('login_token_client');
            $this->data['sub_content']['countCart'] = $this->countProCart(['MaKhachHang'=>$session['client_id']]);
        }else{
            header("Location: "._WEB_ROOT."/dang-nhap.html");
        }
        $this->cart_model = $this->model('CartModel');
        $this->check_model = $this->model('CheckOutModel');
        $this->cus_model = $this->model('CustomerModel', 'admin');
    }

    public function index(){
        $session = Session::data('login_token_client');
        $request = new Request();
        
        $userId = $session['client_id'];
        $this->CheckPro = $this->cart_model->getAllCart(['MaKhachHang' => $userId]);

        // Lấy thông tin khách hàng để hiển thị trên form thanh toán
        $userInfo = $this->cus_model->getUserInfo(['MaKhachHang' => $userId]);
        $this->data['sub_content']['userInfo'] = $userInfo;


        $this->data['sub_content']['msg'] = $request->showErrors('msg', 'msg_type');
        $this->data['sub_content']['page_title']= 'Thanh toán';
        $this->data['content'] = 'pages/checkout';
        $this->render('layouts/client_layout', $this->data, $this->CheckPro);
    }
    

    public function handleCheckOut(){
        $session = Session::data('login_token_client');
        $request = new Request();

        
        
        if ($request->isPost()){
            $body = $request->getFields();
            if (empty($body['email']) || empty($body['address']) || empty($body['name']) || empty($body['phone'])){
                Session::flash('msg', 'Vui lòng nhập đầy đủ dữ liệu');
                Session::flash('msg_type', 'danger');
                Header('Location: ' . $_SERVER['HTTP_REFERER']);
            }else{
                $IdOrder = 0;
                $query = $this->check_model->addOrder([
                    'MaKhachHang'=>$session['client_id'],
                    'NgayDat' => date("Y-m-d H:i:s"),
                    'TongTien' => Session::data('total'),
                    'HoTen' => $body['name'],
                    'Email' => $body['email'],
                    'SoDienThoai' => $body['phone'],
                    'DiaChi' => $body ['address'],
                    'GhiChu'=> (!empty($body['content'])?$body['content']:''),
                    'IdOrder' => $IdOrder
                ]);

                $lastInsertId = $this->check_model->lastInsertId();

                for ($i=0; $i < $this->cart_model->getCountDetailCart(['MaKhachHang' => $session['client_id'] ]) ; $i++) { 
                    $queryDetailOrder = $this->check_model->addOrder([
                        'MaSanPham' => Session::data('sp_'.$i),
                        'SoLuong' => Session::data('sl_'.$i),
                        'Gia' => Session::data('gia_'.$i),
                        'MaDonHang' => $lastInsertId
                    ], 'chitietdonhang');
                }

                $ma_don = "DH" . str_pad($lastInsertId, 6, "0", STR_PAD_LEFT);
                
                $this->check_model->updateOrder([
                    'MaDonHang' => $lastInsertId,
                    'IdOrder' => $ma_don
                ]);

                if ($query && $queryDetailOrder){
                    $products = $this->cart_model->getAllCart(['MaKhachHang'=> $session['client_id'] ]);
                    
                    Mail::sendOrderEmail($body['email'], $ma_don, 'Đang xác nhận', $products, Session::data('total'));
                    
                    foreach($this->cart_model->getAllCart(['MaKhachHang'=> $session['client_id'] ]) as $value){
                        $this->cart_model->deleteDetailCart(['MaSanPham' => $value['MaSanPham']]);
                    }
                    $this->cart_model->delete(['MaGioHang' => $lastInsertId]);

                    

                    // Điều hướng tới trang cảm ơn
                    header('Location: ' . _WEB_ROOT . '/cam-on.html');
                    exit();
                }else{
                    Session::flash('msg', 'Vui lòng thử lại');
                    Session::flash('msg_type', 'danger');
                }
            }
        }
    }
}

?>