<?php 
class Contact extends Controller{

    public $data = [];

    public function __construct()
    {
        if (!empty(Session::data('login_token_client'))){
            $session = Session::data('login_token_client');
            $this->data['sub_content']['countCart'] = $this->countProCart(['MaKhachHang'=>$session['client_id']]);
            $this->data['sub_content']['cate'] = $this->getCate();
        }
    }

    public function index(){
        $request = new Request(); 
        $this->data['sub_content']['msg'] = $request->showErrors('msg', 'msg_type');
        $this->data['sub_content']['page_title']= 'Liên hệ';
        $this->data['sub_content']['nav'] = 'lienhe';
        $this->data['content'] = 'pages/contact';
        $this->render('layouts/client_layout', $this->data);
    }

    public function sendEmail(){
        $request = new Request(); 

        if ($request->isPost()){
            $body = $request->getFields();
            if (empty($body)){
                Session::flash('msg', 'Vui lòng nhập đầy đủ dữ liệu');
                Session::flash('msg_type', 'danger');
            }else{
                $sendMail = Mail::sendCustomer($body['name'], $body['email'], $body['phone'], $body['content']);
                Session::flash('msg', 'Đã gửi thành công');
                Session::flash('msg_type', 'success');
            }
            Header('Location: ' . $_SERVER['HTTP_REFERER']);
            exit;
        }
    }
}

?>