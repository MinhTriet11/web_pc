<?php 
class Thanks extends Controller{

    public $data = [];

    public function __construct()
    {
        $this->data['sub_content']['cate'] = $this->getCate();
        if (!empty(Session::data('login_token_client'))){
            $session = Session::data('login_token_client');
            $this->data['sub_content']['countCart'] = $this->countProCart(['MaKhachHang'=>$session['client_id']]);
        }else{
            header("Location: "._WEB_ROOT."/dang-nhap.html");
        }
    }

    public function index(){
        $this->data['sub_content']['page_title']= 'Cảm ơn bạn đã đặt hàng';
        $this->data['sub_content']['nav'] = 'lienhe';
        $this->data['content'] = 'pages/thanks';
        $this->render('layouts/client_layout', $this->data);
    }
}

?>