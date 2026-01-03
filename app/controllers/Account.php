<?php
class Account extends Controller{

    public $data = [];
    public $account_model;
    public $cus_model;

    public function __construct()
    {
        if (!empty(Session::data('login_token_client'))){
            $session = Session::data('login_token_client');
            $this->data['sub_content']['countCart'] = $this->countProCart(['MaKhachHang'=>$session['client_id']]);
        }
        $this->cus_model = $this->model('CustomerModel', 'admin');
        $this->data['sub_content']['cate'] = $this->getCate();
    }

    public function index(){

        $session = Session::data('login_token_client');
        $userInfo = $this->cus_model->getUserInfo(['MaKhachHang'=>$session['client_id']]);
        $this->data['sub_content']['user'] = $userInfo;

        
        $request = new Request();
        if($request->isPost()){
            $body = $request->getFields();
            
            //update user info
            $dataUpdate = [
                'MaKhachHang'=>$session['client_id'],
                'HoTen' => $body['fullname'],
                'Email' => $body['email'],
                'SoDienThoai' => $body['phone'],
                'DiaChi' => $body['address'],
            ];

            //update password
            if (!empty($body['new_password'])){
                if(isset($body['confirm_password']) && $body['new_password'] === $body['confirm_password']){
                    $dataUpdate['MatKhau'] = Hash::make($body['new_password']);
                }
            }

            $this->cus_model->update($dataUpdate);

            Header('Location: ' . _WEB_ROOT . '/tai-khoan.html');
        }
        

        $this->data['sub_content']['msg'] = $request->showErrors('msg', 'msg_type');

        $this->data['content'] = 'pages/account';
        $this->data['sub_content']['page_title']= 'Tài khoản của tôi';
        $this->data['sub_content']['nav'] = 'account';
        $this->render('layouts/client_layout', $this->data);
    }
}

?>