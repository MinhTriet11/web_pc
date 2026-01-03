<?php 
class Home extends Controller{

    public $model_home;
    public $data = [];
    public $homeProduct = [];

    public function __construct()
    {
        if (!empty(Session::data('login_token_client'))){
            $session = Session::data('login_token_client');
            $this->data['sub_content']['countCart'] = $this->countProCart(['MaKhachHang'=>$session['client_id']]);
        }
        $this->model_home = $this->model('HomeModel');
        $this->data['sub_content']['cate'] = $this->getCate();
        $count = $this->getCountPro();
        $this->homeProduct = $this->getProduct(0,$count);
    }

    public function index(){
        $this->data['sub_content']['page_title']= 'Trang chủ';
        $this->data['sub_content']['nav'] = 'trangchu';
        $this->data['content'] = 'home/index';
        $this->render('layouts/client_layout', $this->data, $this->homeProduct);
    }

}